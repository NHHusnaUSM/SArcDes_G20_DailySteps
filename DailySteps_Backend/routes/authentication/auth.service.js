const argon2 = require('argon2');
const { randomUUID, randomBytes, createHash } = require('node:crypto');
const db = require('../../config/db');

async function registerLearner({ name, email, password, classroom, type_of_disability }) {
  const userId = randomUUID();
  const passwordHash = await argon2.hash(password);

  await db.execute(
    `INSERT INTO USERS
       (user_id, name, email, password_hash, role, classroom, type_of_disability)
     VALUES (?, ?, ?, ?, 'learner', ?, ?)`,
    [userId, name.trim(), email.trim().toLowerCase(), passwordHash,
      classroom.trim(), type_of_disability?.trim() || null]
  );

  return { user_id: userId, role: 'learner' };
}

async function login(email, password) {
  const [rows] = await db.execute(
    'SELECT user_id, role, password_hash FROM USERS WHERE email = ?',
    [email.trim().toLowerCase()]
  );

  const user = rows[0];
  if (!user || !(await argon2.verify(user.password_hash, password))) {
    return null;
  }

  const token = randomBytes(32).toString('hex');
  const tokenHash = createHash('sha256').update(token).digest();

  await db.execute(
    `INSERT INTO AUTH_SESSIONS (token_hash, user_id, expires_at)
     VALUES (?, ?, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 HOUR))`,
    [tokenHash, user.user_id]
  );

  return { token, user_id: user.user_id, role: user.role };
}

async function logout(token) {
  const tokenHash = createHash('sha256').update(token).digest();
  await db.execute('DELETE FROM AUTH_SESSIONS WHERE token_hash = ?', [tokenHash]);
}

module.exports = { registerLearner, login, logout };