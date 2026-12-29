const db = require('../../config/db');

// Check whether the student exists
async function studentExists(studentId) {
    const [rows] = await db.execute(`
        SELECT user_id FROM USERS
        WHERE user_id = ? AND role = 'learner'
    `, [studentId]);

    return rows.length > 0;
}

// Generate performance report
async function getReport(studentId) {
    const [activities] = await db.query(`
        SELECT COUNT(*) AS total FROM ACTIVITIES
    `);

    const [results] = await db.execute(`
        SELECT
            COUNT(DISTINCT CASE
                WHEN ar.is_correct = 1
                THEN q.activity_id
            END) AS completed_activities,
            COALESCE(SUM(p.points_earned), 0) AS total_points,
            COUNT(*) AS total_attempts,
            COALESCE(SUM(ar.is_correct), 0) AS correct_answers
        FROM ASSESSMENT_RESULTS ar
        JOIN QUIZZES q ON ar.quiz_id = q.id
        LEFT JOIN PERFORMANCE p ON ar.result_id = p.result_id
        WHERE ar.student_id = ?
    `, [studentId]);

    const stats = results[0];

    const total = Number(activities[0].total);
    const completed = Number(stats.completed_activities);
    const points = Number(stats.total_points);
    const attempts = Number(stats.total_attempts);
    const correct = Number(stats.correct_answers);

    const [progress] = await db.execute(`
        SELECT
            DATE(ar.attempt_date) AS date,
            COUNT(*) AS attempts,
            SUM(ar.is_correct) AS correct_answers,
            COALESCE(SUM(p.points_earned), 0) AS points
        FROM ASSESSMENT_RESULTS ar
        LEFT JOIN PERFORMANCE p ON ar.result_id = p.result_id
        WHERE ar.student_id = ?
        GROUP BY DATE(ar.attempt_date)
        ORDER BY date ASC
    `, [studentId]);

    const [history] = await db.execute(`
        SELECT
            ar.result_id,
            ar.quiz_id,
            ar.is_correct,
            COALESCE(p.points_earned, 0) AS points_earned,
            ar.attempt_date
        FROM ASSESSMENT_RESULTS ar
        LEFT JOIN PERFORMANCE p ON ar.result_id = p.result_id
        WHERE ar.student_id = ?
        ORDER BY ar.attempt_date DESC, ar.result_id DESC
    `, [studentId]);

    return {
        student_id: studentId,
        total_activities: total,
        completed_activities: completed,
        total_points: points,
        completion_percentage: total
            ? Number((completed / total * 100).toFixed(2)) : 0,
        total_attempts: attempts,
        correct_answers: correct,
        success_rate: attempts
            ? Number((correct / attempts * 100).toFixed(2)) : 0,
        progress_over_time: progress,
        assessment_history: history
    };
}

// Record assessment result
async function recordResult(studentId, quizId, isCorrect) {
    const connection = await db.getConnection();

    try {
        await connection.beginTransaction();

        const [quizzes] = await connection.execute(
            'SELECT id FROM QUIZZES WHERE id = ?',
            [quizId]
        );

        if (quizzes.length === 0) {
            await connection.rollback();
            return null;
        }

        const correct = isCorrect ? 1 : 0;
        const points = correct ? 10 : 0;

        const [result] = await connection.execute(`
            INSERT INTO ASSESSMENT_RESULTS
            (student_id, quiz_id, is_correct)
            VALUES (?, ?, ?)
        `, [studentId, quizId, correct]);

        await connection.execute(`
            INSERT INTO PERFORMANCE
            (result_id, points_earned)
            VALUES (?, ?)
        `, [result.insertId, points]);

        await connection.commit();

        return {
            result_id: result.insertId,
            student_id: studentId,
            quiz_id: quizId,
            is_correct: correct,
            points_earned: points
        };

    } catch (error) {
        await connection.rollback();
        throw error;
    } finally {
        connection.release();
    }
}

module.exports = {
    studentExists,
    getReport,
    recordResult
};