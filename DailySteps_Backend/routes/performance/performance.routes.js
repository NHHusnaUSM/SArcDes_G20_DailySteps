const express = require('express');
const requireRole = require('../../middleware/requireRole');
const assessment = require('../activity/assessment');
const { ActivityError } = require('../activity/activity.service');
const performance = require('./performance.db');
const { buildReport } = require('./report');

const router = express.Router();
const teacher = requireRole('teacher');

function isUuid(value) {
    return typeof value === 'string' &&
        /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(value);
}

function validSubmission(body) {
    if (!isUuid(body?.attemptId) || !Number.isInteger(body.durationSeconds) ||
        body.durationSeconds < 0 || body.durationSeconds > 86400) return false;

    const guided = Object.hasOwn(body, 'taps');
    const fields = guided
        ? ['routineId', 'objectId', 'taps']
        : ['activityId', 'quizId', 'period', 'pictureIds'];

    // Keep identity, grades and points entirely server-side.
    const keys = ['attemptId', 'durationSeconds', ...fields];
    if (Object.keys(body).length !== keys.length || !keys.every(key => Object.hasOwn(body, key))) {
        return false;
    }

    if (guided) {
        return [body.routineId, body.objectId].every(id =>
            Number.isInteger(id) && id > 0 && id <= 4294967295) &&
            Array.isArray(body.taps) && body.taps.length > 0 && body.taps.length <= 1000 &&
            body.taps.every(id => typeof id === 'string' && /^[a-f0-9]{6}$/.test(id));
    }

    return typeof body.quizId === 'string' && typeof body.activityId === 'string' &&
        typeof body.period === 'string' && Array.isArray(body.pictureIds) &&
        body.pictureIds.length === 5 && body.pictureIds.every(id => typeof id === 'string');
}

function sendError(res, status, code, message) {
    return res.status(status).json({ error: { code, message } });
}

router.get('/students', teacher, async (req, res) => {
    const data = await performance.listStudents(req.user.user_id);
    res.set('Cache-Control', 'no-store').json({ data });
});

router.get('/report/:studentId', teacher, async (req, res) => {
    const { studentId } = req.params;
    if (!isUuid(studentId)) {
        return sendError(res, 400, 'INVALID_STUDENT_ID', 'Invalid student ID.');
    }

    const teacherId = req.user.user_id;
    const student = await performance.assignedStudent(teacherId, studentId);
    if (!student) {
        return sendError(res, 404, 'STUDENT_NOT_FOUND', 'Student not found.');
    }
    const [routines, history] = await Promise.all([
        performance.routineTotals(),
        performance.history(teacherId, studentId)
    ]);
    res.set('Cache-Control', 'no-store').json({ data: buildReport(student, routines, history) });
});

router.post('/result', requireRole('learner'), async (req, res) => {
    if (!validSubmission(req.body)) {
        return sendError(res, 400, 'INVALID_ASSESSMENT_DATA', 'Invalid assessment data.');
    }
    let grade;
    try {
        grade = await assessment.evaluateAttempt(req.body);
    } catch (error) {
        if (error instanceof ActivityError) {
            return sendError(res, error.status, error.code, error.message);
        }
        throw error;
    }
    const saved = await performance.recordResult(req.user.user_id, req.body, grade);
    if (!saved) {
        return sendError(res, 409, 'ATTEMPT_CONFLICT', 'That attempt ID is already in use.');
    }

    const { created, ...result } = saved;
    result.wrong_taps = result.step_mistakes.reduce((sum, n) => sum + n, 0);
    res.status(created ? 201 : 200).json({ success: true, result });
});

module.exports = router;
