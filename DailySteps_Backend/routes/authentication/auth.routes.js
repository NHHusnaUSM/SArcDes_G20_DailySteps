const express = require('express');
const authService = require('./auth.service');
const requireRole = require('../../middleware/requireRole');

const router = express.Router();

function sendError(res, status, code, message) {
  return res.status(status).json({ error: { code, message } });
}

function clean(value) {
  return typeof value === 'string' ? value.trim() : '';
}

function validEmail(email) {
  return [...email].length <= 254 && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function validPassword(password) {
  if (typeof password !== 'string') return false;
  const length = [...password].length;
  return length >= 12 && length <= 128;
}

router.get('/teachers', async (req, res) => {
  res.set('Cache-Control', 'no-store');
  res.json({ data: await authService.listTeachers() });
});

router.post('/register', async (req, res) => {
  const { role = 'learner', assigned_teacher_id, type_of_disability, password, invitation_code } = req.body || {};
  const name = clean(req.body?.name);
  const email = clean(req.body?.email);
  const classroom = clean(req.body?.classroom);

  if (!name || [...name].length > 120) {
    return sendError(res, 400, 'INVALID_NAME', 'Enter a name of up to 120 characters.');
  }
  if (!validEmail(email)) {
    return sendError(res, 400, 'INVALID_EMAIL', 'Enter a valid email address.');
  }
  if (!validPassword(password)) {
    return sendError(res, 400, 'INVALID_PASSWORD', 'Use a password of 12 to 128 characters.');
  }
  if (role === 'teacher') {
    if (!authService.validInvitation(invitation_code)) {
      return sendError(res, 403, 'INVALID_INVITATION', 'A valid teacher invitation is required.');
    }
    if (!classroom || [...classroom].length > 100) {
      return sendError(res, 400, 'INVALID_CLASSROOM', 'Enter a classroom of up to 100 characters.');
    }
  } else if (role === 'learner') {
    if (typeof assigned_teacher_id !== 'string' ||
        !/^[a-f\d]{8}-(?:[a-f\d]{4}-){3}[a-f\d]{12}$/i.test(assigned_teacher_id)) {
      return sendError(res, 400, 'INVALID_TEACHER', 'Choose a teacher from the list.');
    }
    if (type_of_disability != null &&
        (typeof type_of_disability !== 'string' || [...type_of_disability].length > 120)) {
      return sendError(res, 400, 'INVALID_DISABILITY', 'Use up to 120 characters for disability type.');
    }
  } else {
    return sendError(res, 400, 'INVALID_ROLE', 'Choose Learner or Teacher.');
  }

  try {
    const user = await authService.register({
      name, email, password, role, classroom, assigned_teacher_id, type_of_disability
    });
    if (!user) {
      return sendError(res, 400, 'INVALID_TEACHER', 'This teacher is no longer available. Choose another teacher.');
    }
    return res.status(201).json(user);
  } catch (error) {
    if (error.code === 'ER_DUP_ENTRY') {
      return sendError(res, 409, 'EMAIL_IN_USE', 'An account with this email already exists.');
    }
    return sendError(res, 500, 'INTERNAL_ERROR', 'Unable to create the account right now.');
  }
});

router.post('/login', async (req, res) => {
  const email = clean(req.body?.email);
  const password = req.body?.password;

  if (!validEmail(email) || !validPassword(password)) {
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

router.get('/me', requireRole('learner', 'teacher'), (req, res) => {
  res.set('Cache-Control', 'no-store');
  return res.json({ data: req.user });
});

router.get('/teacher/me', requireRole('teacher'), (req, res) => {
  return res.json({ user_id: req.user.user_id, role: req.user.role });
});

module.exports = router;
