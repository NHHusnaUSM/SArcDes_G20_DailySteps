
const express = require('express');

const router = express.Router();

const AuthenticationController = require('../Controllers/AuthenticationController');

// ==========================================
// AUTHENTICATION API ROUTES
// ==========================================

// Teacher registration
router.post('/register/teacher', (req, res) =>
    AuthenticationController.registerTeacher(req, res)
);

// Learner registration
router.post('/register/learner', (req, res) =>
    AuthenticationController.registerLearner(req, res)
);

// User login
router.post('/login', (req, res) =>
    AuthenticationController.login(req, res)
);

// Get registered teachers
router.get('/teachers', (req, res) =>
    AuthenticationController.getTeachers(req, res)
);

module.exports = router;
