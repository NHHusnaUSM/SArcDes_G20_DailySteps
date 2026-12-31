const argon2 = require('argon2');
const { randomUUID, randomBytes, createHash, timingSafeEqual } = require('node:crypto');
const db = require('../../config/db');

function digest(value) {
  return createHash('sha256').update(value).digest();
}

function validInvitation(code) {
  const expected = process.env.TEACHER_REGISTRATION_CODE;
  return Boolean(expected?.trim()) && typeof code === 'string'
    && timingSafeEqual(digest(expected), digest(code));
}

async function listTeachers() {
  const [rows] = await db.execute(
    "SELECT user_id, name, classroom FROM USERS WHERE role = 'teacher' ORDER BY name, classroom, user_id"
  );
  return rows;
}

async function register({ name, email, password, role, classroom, assigned_teacher_id, type_of_disability }) {
  const userId = randomUUID();
  const passwordHash = await argon2.hash(password);
  const connection = await db.getConnection();

  try {
    await connection.beginTransaction();
    if (role === 'learner') {
      const [teachers] = await connection.execute(
        "SELECT classroom FROM USERS WHERE user_id = ? AND role = 'teacher' FOR UPDATE",
        [assigned_teacher_id]
      );
      if (!teachers.length) {
        await connection.rollback();
        return null;
      }
      classroom = teachers[0].classroom;
    }

    await connection.execute(
      `INSERT INTO USERS
         (user_id, name, email, password_hash, role, classroom, type_of_disability)
       VALUES (?, ?, ?, ?, ?, ?, ?)`,
      [userId, name, email.toLowerCase(), passwordHash, role, classroom,
        role === 'learner' ? type_of_disability?.trim() || null : null]
    );

    if (role === 'learner') {
      await connection.execute(
        'INSERT INTO LEARNER_TEACHERS (student_id, teacher_id) VALUES (?, ?)',
        [userId, assigned_teacher_id]
      );
    }
    await connection.commit();
    return { user_id: userId, role };
  } catch (error) {
    await connection.rollback();
    throw error;
  } finally {
    connection.release();
  }
}

async function login(email, password) {
  const [rows] = await db.execute(
    'SELECT user_id, name, email, classroom, role, password_hash FROM USERS WHERE email = ?',
    [email.trim().toLowerCase()]
  );

  const user = rows[0];
  if (!user || !(await argon2.verify(user.password_hash, password))) {
    return null;
  }

  const token = randomBytes(32).toString('hex');
  await db.execute(
    `INSERT INTO AUTH_SESSIONS (token_hash, user_id, expires_at)
     VALUES (?, ?, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 HOUR))`,
    [digest(token), user.user_id]
  );

  const { user_id, name, email: address, classroom, role } = user;
  return { token, user_id, name, email: address, classroom, role };
}

async function logout(token) {
  await db.execute('DELETE FROM AUTH_SESSIONS WHERE token_hash = ?', [digest(token)]);
}

module.exports = { validInvitation, listTeachers, register, login, logout };
