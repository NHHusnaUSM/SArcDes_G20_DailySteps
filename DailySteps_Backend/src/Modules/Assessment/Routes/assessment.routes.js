
const express = require('express');
const router = express.Router();

const AssessmentController = require('../Controllers/AssessmentController');

const { verifyToken } = require('../../Authentication/Middleware/AuthenticationMiddleware');

// ==========================================
// PROTECTED ASSESSMENT ROUTES
// ==========================================

// Submit completed assessment
router.post('/submit', verifyToken, (req, res) =>
    AssessmentController.submitAssessment(req, res)
);

// Get authenticated learner's assessment history
router.get('/history', verifyToken, (req, res) =>
    AssessmentController.getAssessmentHistory(req, res)
);

module.exports = router;
