const express = require('express');
const authService = require('./auth.service');
const requireRole = require('../../middleware/requireRole');

const router = express.Router();

function sendError(res, status, code, message) {
  return res.status(status).json({ error: { code, message } });
}

router.post('/register', async (req, res) => {
  const body = req.body || {};
  const name = typeof body.name === 'string' ? body.name.trim() : '';
  const email = typeof body.email === 'string' ? body.email.trim() : '';
  const classroom = typeof body.classroom === 'string' ? body.classroom.trim() : '';
  const password = body.password;
  const disability = body.type_of_disability;

  if (!name || name.length > 120 || !classroom || classroom.length > 100) {
    return sendError(res, 400, 'INVALID_INPUT', 'Enter a valid name and classroom.');
  }

  if (email.length > 254 || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return sendError(res, 400, 'INVALID_EMAIL', 'Enter a valid email address.');
  }

  if (typeof password !== 'string' || password.length < 12 || password.length > 128) {
    return sendError(res, 400, 'INVALID_PASSWORD', 'Use a password of 12 to 128 characters.');
  }

  if (disability != null && (typeof disability !== 'string' || disability.length > 120)) {
    return sendError(res, 400, 'INVALID_INPUT', 'Use up to 120 characters for disability type.');
  }

  if (body.role !== undefined && body.role !== 'learner') {
    return sendError(res, 400, 'INVALID_ROLE', 'This form creates learner accounts only.');
  }

  try {
    const user = await authService.registerLearner({
      name, email, classroom, password, type_of_disability: disability
    });
    return res.status(201).json(user);
  } catch (error) {
    if (error.code === 'ER_DUP_ENTRY') {
      return sendError(res, 409, 'EMAIL_IN_USE', 'An account with this email already exists.');
    }
    return sendError(res, 500, 'INTERNAL_ERROR', 'Unable to create the account right now.');
  }
});

router.post('/login', async (req, res) => {
  const { email, password } = req.body || {};

  if (typeof email !== 'string' || !email.trim() ||
      typeof password !== 'string' || !password || password.length > 128) {
    return sendError(res, 400, 'INVALID_INPUT', 'Enter a valid email and password.');
  }

  try {
    const session = await authService.login(email, password);
    if (!session) {
      return sendError(res, 401, 'INVALID_CREDENTIALS', 'Incorrect email or password.');
    }

    res.set('Cache-Control', 'no-store');
    return res.json(session);
  } catch {
    return sendError(res, 500, 'INTERNAL_ERROR', 'Unable to log in right now.');
  }
});

router.post('/logout', async (req, res) => {
  const authorization = req.get('Authorization') || '';
  const match = /^Bearer ([a-f0-9]{64})$/i.exec(authorization);

  if (!match) {
    return sendError(res, 401, 'UNAUTHORIZED', 'A session token is required.');
  }

  try {
    await authService.logout(match[1]);
    return res.sendStatus(204);
  } catch {
    return sendError(res, 500, 'INTERNAL_ERROR', 'Unable to log out right now.');
  }
});

router.get('/teacher/me', requireRole('teacher'), (req, res) => {
  return res.json({ user_id: req.user.user_id, role: req.user.role });
});

module.exports = router;