const { test } = require('node:test');
const assert = require('node:assert/strict');
const { once } = require('node:events');
const { createHash, randomUUID } = require('node:crypto');
const express = require('express');
const db = require('../../config/db');
const { buildReport } = require('./report');
const performance = require('./performance.db');

const learner = { user_id: randomUUID(), name: 'Sample learner' };
const routines = [
    { period: 'morning', label: 'Morning', routine_id: 1, object_count: 2 },
    { period: 'afternoon', label: 'Afternoon', routine_id: 4, object_count: 3 }
];
const brush = {
    period: 'morning', routine_id: 1, routine_name: 'Brush Your Teeth',
    object_id: 101, object_name: 'Toothbrush', quiz_id: 'brush',
    score: 67, first_try_correct: 2, total_questions: 3,
    wrong_taps: 1, step_mistakes: [1, 0, 0], duration_seconds: 20,
    date: '2026-12-01 10:10:00', points_earned: 0, is_correct: 0
};
const water = {
    period: 'afternoon', routine_id: 4, routine_name: 'Wash Your Hands',
    object_id: 402, object_name: 'Water', quiz_id: 'water',
    score: 100, first_try_correct: 4, total_questions: 4,
    wrong_taps: 0, step_mistakes: [0, 0, 0, 0], duration_seconds: 30,
    date: '2026-12-01 14:20:00', points_earned: 10, is_correct: 1
};

test('Reports distinguish the mean score from first-try accuracy', () => {
    const report = buildReport(learner, routines, [brush, water]);
    assert.equal(report.average_score, 84);
    assert.equal(report.first_try_correct, 6);
    assert.equal(report.total_questions, 7);
    assert.equal(report.first_try_percentage, 86);
    assert.equal(report.total_duration, 50);
    assert.equal(report.average_duration, 25);
    assert.equal(report.wrong_taps, 1);
    assert.equal(report.total_points, 10);
    assert.equal(report.weakest_daypart.id, 'morning');
    assert.equal(report.completed_objects, 2);
    assert.equal(report.completed_routines, 0);
    assert.equal(report.assessment_history[0].object_name, 'Water');
});

test('Completing each object once finishes the routine, including after retries', () => {
    const toothpaste = { ...brush, object_id: 102, object_name: 'Toothpaste', quiz_id: 'paste' };
    const repeated = { ...brush, wrong_taps: 3, step_mistakes: [3, 0, 0] };
    const report = buildReport(learner, routines, [brush, repeated, toothpaste, toothpaste]);
    assert.equal(report.total_attempts, 4);
    assert.equal(report.completed_objects, 2);
    assert.equal(report.completed_routines, 1);
    assert.equal(report.dayparts[0].completion_percentage, 100);
    assert.equal(report.activity_history.length, 1);
    assert.equal(report.objects[0].steps_with_mistakes, 2);
    assert.equal(report.objects[0].wrong_taps, 4);
    assert.deepEqual(report.objects[0].step_mistakes, [4, 0, 0]);
    assert.equal(report.objects[0].practice_step, 1);
    assert.deepEqual(report.steps, [{ step: 1, mistake_count: 6, assessment_count: 4 }]);
});

test('A new learner and a legacy result both have no measured step accuracy', () => {
    const empty = buildReport(learner, routines, []);
    assert.equal(empty.total_attempts, 0);
    assert.equal(empty.average_score, null);
    assert.equal(empty.weakest_daypart, null);
    const history = [{ score: null, date: '2026-11-01 09:00:00', is_correct: 1, points_earned: 10 }];
    const report = buildReport(learner, routines, history);
    assert.equal(report.total_attempts, 1);
    assert.equal(report.total_questions, 0);
    assert.equal(report.total_points, 10);
    assert.equal(report.scored_attempts, 0);
    assert.equal(report.completed_objects, 0);
});

test('A duplicate attempt rolls back the provisional result before returning its original grade', async t => {
    const input = { attemptId: randomUUID(), taps: ['123456', '234567', '345678'], durationSeconds: 10 };
    const grade = { quizId: 'brush', period: 'morning', score: 100, mistakesByStep: [0, 0, 0], correctCount: 3, totalQuestions: 3 };
    const calls = [];
    const connection = {
        async beginTransaction() { calls.push('begin'); },
        async execute(sql, args) {
            if (sql.includes('INSERT INTO ASSESSMENT_RESULTS')) return [{ insertId: 8 }];
            if (sql.includes('INSERT INTO ATTEMPT_DETAILS')) {
                throw Object.assign(new Error('duplicate'), { code: 'ER_DUP_ENTRY' });
            }
            assert.match(sql, /WHERE d.attempt_id = \? AND ar.student_id = \?/);
            assert.deepEqual(args, [input.attemptId, learner.user_id]);
            calls.push('read');
            return [[{
                result_id: 7, quiz_id: 'brush', period_id: 'morning', duration_seconds: 10,
                choices: input.taps, step_mistakes: [0, 0, 0], points_earned: 10,
                score: 100, first_try_correct: 3, total_questions: 3
            }]];
        },
        async rollback() { calls.push('rollback'); },
        release() { calls.push('release'); }
    };
    t.mock.method(db, 'getConnection', async () => connection);
    const replay = await performance.recordResult(learner.user_id, input, grade);
    assert.equal(replay.result_id, 7);
    assert.equal(replay.created, false);
    assert.deepEqual(calls, ['begin', 'rollback', 'read', 'release']);
    const changed = { ...input, durationSeconds: 11 };
    assert.equal(await performance.recordResult(learner.user_id, changed, grade), null);
});

test('Only assigned teachers see reports and only learners submit choices', async t => {
    const app = express();
    app.use(express.json());
    app.use('/performance', require('./performance.routes'));
    const teacherId = randomUUID();
    const teacher = 'a'.repeat(64);
    const child = 'b'.repeat(64);
    const hash = token => createHash('sha256').update(token).digest();
    t.mock.method(db, 'execute', async (sql, [digest]) => {
        assert.match(sql, /AUTH_SESSIONS/);
        if (digest.equals(hash(teacher))) return [[{ user_id: teacherId, role: 'teacher' }]];
        if (digest.equals(hash(child))) return [[{ user_id: learner.user_id, role: 'learner' }]];
        return [[]];
    });
    t.mock.method(performance, 'assignedStudent', async (teacher, id) => {
        assert.equal(teacher, teacherId);
        return id === learner.user_id ? learner : null;
    });
    t.mock.method(performance, 'routineTotals', async () => routines);
    t.mock.method(performance, 'history', async () => [brush, water]);
    const server = app.listen(0, '127.0.0.1');
    t.after(() => new Promise(resolve => server.close(resolve)));
    await once(server, 'listening');
    async function request(route, token, status, body) {
        const headers = { 'Content-Type': 'application/json' };
        if (token) headers.Authorization = 'Bearer ' + token;
        const res = await fetch('http://127.0.0.1:' + server.address().port + '/performance/' + route, {
            headers, method: body ? 'POST' : 'GET', body: JSON.stringify(body)
        });
        assert.equal(res.status, status);
        return res.json();
    }
    const report = 'report/' + learner.user_id;
    await request('students', null, 401);
    await request(report, 'c'.repeat(64), 401);
    await request(report, child, 403);
    await request('report/' + randomUUID(), teacher, 404);
    assert.equal((await request(report, teacher, 200)).data.average_score, 84);
    const attempt = { attemptId: randomUUID(), routineId: 1, objectId: 101, durationSeconds: 20, taps: ['abcdef', '123456', 'deadbe'] };
    await request('result', teacher, 403, attempt);
    for (const field of ['student_id', 'score', 'is_correct', 'points_earned']) {
        await request('result', child, 400, { ...attempt, [field]: 1 });
    }
});
