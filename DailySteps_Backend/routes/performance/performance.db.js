const db = require('../../config/db');

async function listStudents(teacherId) {
    const [rows] = await db.execute(`
        SELECT u.user_id, u.name, u.email, COUNT(ar.result_id) AS assessment_attempts,
               COUNT(DISTINCT ra.object_id) AS completed_objects,
               (SELECT COUNT(*) FROM ROUTINE_ACTIVITIES) AS total_objects,
               ROUND(AVG(d.score)) AS average_score
        FROM LEARNER_TEACHERS lt
        JOIN USERS u ON u.user_id = lt.student_id AND u.role = 'learner'
        LEFT JOIN ASSESSMENT_RESULTS ar ON ar.student_id = u.user_id
        LEFT JOIN ATTEMPT_DETAILS d ON d.result_id = ar.result_id
        LEFT JOIN QUIZZES q ON q.id = ar.quiz_id
        LEFT JOIN ROUTINE_ACTIVITIES ra ON ra.activity_id = q.activity_id AND d.result_id IS NOT NULL
        WHERE lt.teacher_id = ?
        GROUP BY u.user_id, u.name, u.email
        ORDER BY u.name, u.user_id
    `, [teacherId]);

    return rows.map(({ user_id, name, email, ...performance }) => ({
        user_id, name, email, performance
    }));
}

async function assignedStudent(teacherId, studentId) {
    const [rows] = await db.execute(`
        SELECT u.user_id, u.name, u.email
        FROM LEARNER_TEACHERS lt
        JOIN USERS u ON u.user_id = lt.student_id AND u.role = 'learner'
        WHERE lt.teacher_id = ? AND lt.student_id = ?
    `, [teacherId, studentId]);
    return rows[0];
}

async function routineTotals() {
    const [rows] = await db.query(`
        SELECT p.id AS period, p.title AS label, r.id AS routine_id,
               r.name AS routine_name, COUNT(ra.object_id) AS object_count
        FROM PERIODS p
        LEFT JOIN ROUTINES r ON r.period_id = p.id
        LEFT JOIN ROUTINE_ACTIVITIES ra ON ra.routine_id = r.id
        GROUP BY p.id, p.title, p.display_order, r.id, r.name
        ORDER BY p.display_order, r.id
    `);
    return rows;
}

// MySQL returns JSON values as arrays and MariaDB as strings.
function arrayValue(value) {
    return typeof value === 'string' ? JSON.parse(value) : value;
}

async function history(teacherId, studentId) {
    const [rows] = await db.execute(`
        SELECT ar.result_id, ar.quiz_id, ar.is_correct, ar.attempt_date AS date,
               COALESCE(p.points_earned, 0) AS points_earned,
               d.period_id AS period, d.score, d.duration_seconds,
               d.first_try_correct, d.total_questions, d.step_mistakes,
               r.id AS routine_id, r.name AS routine_name, ra.object_id,
               a.title AS object_name
        FROM LEARNER_TEACHERS lt
        JOIN ASSESSMENT_RESULTS ar ON ar.student_id = lt.student_id
        JOIN QUIZZES q ON q.id = ar.quiz_id
        JOIN ACTIVITIES a ON a.id = q.activity_id
        LEFT JOIN PERFORMANCE p ON p.result_id = ar.result_id
        LEFT JOIN ATTEMPT_DETAILS d ON d.result_id = ar.result_id
        LEFT JOIN ROUTINE_ACTIVITIES ra ON ra.activity_id = a.id
        LEFT JOIN ROUTINES r ON r.id = ra.routine_id
        WHERE lt.teacher_id = ? AND lt.student_id = ?
        ORDER BY ar.attempt_date ASC, ar.result_id ASC
    `, [teacherId, studentId]);

    for (const row of rows) {
        row.step_mistakes = arrayValue(row.step_mistakes);
        row.wrong_taps = row.step_mistakes?.reduce((sum, n) => sum + n, 0) ?? null;
    }
    return rows;
}

async function previousAttempt(connection, studentId, attemptId) {
    const [rows] = await connection.execute(`
        SELECT ar.result_id, ar.quiz_id, d.score, d.first_try_correct, d.total_questions,
               d.duration_seconds, d.step_mistakes, d.period_id, d.choices, p.points_earned
        FROM ATTEMPT_DETAILS d
        JOIN ASSESSMENT_RESULTS ar ON ar.result_id = d.result_id
        JOIN PERFORMANCE p ON p.result_id = d.result_id
        WHERE d.attempt_id = ? AND ar.student_id = ?
    `, [attemptId, studentId]);
    return rows[0];
}

async function recordResult(studentId, input, grade) {
    const connection = await db.getConnection();
    const choices = JSON.stringify(input.taps ?? input.pictureIds);
    const perfect = grade.correctCount === grade.totalQuestions;
    const points = perfect ? 10 : 0;
    try {
        await connection.beginTransaction();
        const [result] = await connection.execute(`
            INSERT INTO ASSESSMENT_RESULTS (student_id, quiz_id, is_correct)
            VALUES (?, ?, ?)
        `, [studentId, grade.quizId, perfect ? 1 : 0]);

        await connection.execute(`
            INSERT INTO ATTEMPT_DETAILS
                (result_id, attempt_id, period_id, duration_seconds, score,
                 first_try_correct, total_questions, step_mistakes, choices)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        `, [result.insertId, input.attemptId, grade.period, input.durationSeconds,
            grade.score, grade.correctCount, grade.totalQuestions,
            JSON.stringify(grade.mistakesByStep), choices]);

        await connection.execute(`
            INSERT INTO PERFORMANCE (result_id, points_earned) VALUES (?, ?)
        `, [result.insertId, points]);

        await connection.commit();
        return {
            created: true,
            result_id: result.insertId,
            score: grade.score,
            first_try_correct: grade.correctCount,
            total_questions: grade.totalQuestions,
            step_mistakes: grade.mistakesByStep,
            points_earned: points
        };
    } catch (error) {
        await connection.rollback();
        if (error.code !== 'ER_DUP_ENTRY') throw error;

        // The unique key arbitrates two concurrent saves, including network retries.
        const row = await previousAttempt(connection, studentId, input.attemptId);
        if (!row || row.quiz_id !== grade.quizId || row.period_id !== grade.period ||
            row.duration_seconds !== input.durationSeconds ||
            JSON.stringify(arrayValue(row.choices)) !== choices) {
            return null;
        }
        return {
            created: false,
            result_id: row.result_id,
            score: row.score,
            first_try_correct: row.first_try_correct,
            total_questions: row.total_questions,
            step_mistakes: arrayValue(row.step_mistakes),
            points_earned: row.points_earned
        };
    } finally {
        connection.release();
    }
}

module.exports = { listStudents, assignedStudent, routineTotals, history, recordResult };
