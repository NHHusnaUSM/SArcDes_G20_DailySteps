const express = require('express');
const router = express.Router();

const PerformanceController = require('../Controllers/PerformanceController');

const {
    verifyToken
} = require('../../Authentication/Middleware/AuthenticationMiddleware');

// ==========================================
// PROTECTED PERFORMANCE ROUTES
// ==========================================

// GET ALL LEARNERS ASSIGNED TO THE TEACHER
router.get('/students', verifyToken, (req, res) =>
    PerformanceController.getStudents(req, res)
);

// GET DETAILED PERFORMANCE OF ONE LEARNER
router.get('/students/:learnerId', verifyToken, (req, res) =>
    PerformanceController.getStudentPerformance(req, res)
);

module.exports = router;
