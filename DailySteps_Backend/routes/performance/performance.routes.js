const express = require('express');
const router = express.Router();
const performance = require('./performance.db');

// Validate UUID student ID
function validStudentId(id) {
    return typeof id === 'string' &&
        /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(id);
}

// Standardized error response
function sendError(res, status, code, message) {
    return res.status(status).json({
        error: { code, message }
    });
}

// Retrieve student performance report
router.get('/report/:studentId', async (req, res, next) => {
    try {
        const studentId = req.params.studentId;

        if (!validStudentId(studentId)) {
            return sendError(
                res, 400, 'INVALID_STUDENT_ID',
                'Invalid student ID.'
            );
        }

        if (!(await performance.studentExists(studentId))) {
            return sendError(
                res, 404, 'STUDENT_NOT_FOUND',
                'Student not found.'
            );
        }

        const report = await performance.getReport(studentId);

        res.json(report);

    } catch (error) {
        next(error);
    }
});

// Submit assessment result
router.post('/result', async (req, res, next) => {
    try {
        const { student_id, quiz_id, is_correct } = req.body || {};

        if (
            !validStudentId(student_id) ||
            typeof quiz_id !== 'string' ||
            quiz_id.trim() === '' ||
            quiz_id.length > 128 ||
            ![0, 1, true, false].includes(is_correct)
        ) {
            return sendError(
                res, 400, 'INVALID_ASSESSMENT_DATA',
                'Invalid assessment data.'
            );
        }

        if (!(await performance.studentExists(student_id))) {
            return sendError(
                res, 404, 'STUDENT_NOT_FOUND',
                'Student not found.'
            );
        }

        const result = await performance.recordResult(
            student_id,
            quiz_id,
            is_correct
        );

        if (!result) {
            return sendError(
                res, 404, 'QUIZ_NOT_FOUND',
                'Quiz not found.'
            );
        }

        res.status(201).json({
            message: 'Assessment result recorded successfully.',
            ...result
        });

    } catch (error) {
        next(error);
    }
});

module.exports = router;