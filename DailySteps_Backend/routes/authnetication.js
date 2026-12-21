const express = require('express');
const argon2 = require('argon2');
const { randomUUID, randomBytes, createHash } = require('node:crypto');
const db = require('../database/connection');
const requireRole = require('../middleware/requireRole');
const router = express.Router();
router.post('/register', async (req, res) => {
  const body = req.body || {};
  const name = typeof body.name === 'string' ? body.name.trim() : '';
  const email = typeof body.email === 'string' ? body.email.trim().toLowerCase() : '';
  const classroom = typeof body.classroom === 'string' ? body.classroom.trim() : '';
  const password = body.password;
  const disability = body.type_of_disability;

  if (!name || name.length > 120 || !classroom || classroom.length > 100) {
    return res.status(400).json({ message: 'Enter a valid name and classroom.' });
  }

  if (email.length > 254 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return res.status(400).json({ message: 'Enter a valid email address.' });
  }

  if (typeof password !== 'string' || password.length < 12 || password.length > 128) {
    return res.status(400).json({ message: 'Use a password of 12 to 128 characters.' });
  }

  if (disability != null && (typeof disability !== 'string' || disability.length > 120)) {
    return res.status(400).json({ message: 'Use up to 120 characters for disability type.' });
  }

  if (body.role !== undefined && body.role !== 'learner') {
    return res.status(400).json({ message: 'This form creates learner accounts only.' });
  }

  try {
    const userId = randomUUID();
    const passwordHash = await argon2.hash(password);

    await db.execute(
      `INSERT INTO USERS
         (user_id, name, email, password_hash, role, classroom, type_of_disability)
       VALUES (?, ?, ?, ?, 'learner', ?, ?)`,
      [userId, name, email, passwordHash, classroom, disability?.trim() || null]
    );

    return res.status(201).json({ user_id: userId, role: 'learner' });
  } catch (error) {
    if (error.code === 'ER_DUP_ENTRY') {
      return res.status(409).json({ message: 'An account with this email already exists.' });
    }
    return res.status(500).json({ message: 'Unable to create the account right now.' });
  }
});
router.post('/login', async (req, res) => {
  const { email, password } = req.body || {};

  if (typeof email !== 'string' || !email.trim() ||
      typeof password !== 'string' || !password || password.length > 128) {
    return res.status(400).json({ message: 'Enter a valid email and password.' });
  }

  try {
    const [rows] = await db.execute(
      'SELECT user_id, role, password_hash FROM USERS WHERE email = ?',
      [email.trim().toLowerCase()]
    );

    const user = rows[0];
    if (!user || !(await argon2.verify(user.password_hash, password))) {
      return res.status(401).json({ message: 'Incorrect email or password.' });
    }

    const token = randomBytes(32).toString('hex');
    const tokenHash = createHash('sha256').update(token).digest();

    await db.execute(
      `INSERT INTO AUTH_SESSIONS (token_hash, user_id, expires_at)
       VALUES (?, ?, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 HOUR))`,
      [tokenHash, user.user_id]
    );

    res.set('Cache-Control', 'no-store');
    return res.json({ token, user_id: user.user_id, role: user.role });
  } catch (error) {
    return res.status(500).json({ message: 'Unable to log in right now.' });
  }
});
router.post('/logout', async (req, res) => {
  const authorization = req.get('Authorization') || '';
  const match = /^Bearer ([a-f0-9]{64})$/i.exec(authorization);

  if (!match) {
    return res.status(401).json({ message: 'A session token is required.' });
  }

  try {
    const tokenHash = createHash('sha256').update(match[1]).digest();
    await db.execute('DELETE FROM AUTH_SESSIONS WHERE token_hash = ?', [tokenHash]);
    return res.sendStatus(204);
  } catch (error) {
    return res.status(500).json({ message: 'Unable to log out right now.' });
  }
});
router.get('/teacher/me', requireRole('teacher'), (req, res) => {
  return res.json({ user_id: req.user.user_id, role: req.user.role });
});
module.exports = router;