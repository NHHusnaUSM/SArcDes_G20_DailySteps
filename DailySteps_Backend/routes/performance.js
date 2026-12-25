const express = require('express');
const router = express.Router();
const db = require('../performance-db');

// Generate student performance report
router.get('/report/:studentId', async (req, res) => {
    try {
        const studentId = Number(req.params.studentId);

        if (!Number.isSafeInteger(studentId) || studentId <= 0) {
            return res.status(400).json({
                message: 'Invalid student ID'
            });
        }

        // Total available activities
        const [activities] = await db.query(`
            SELECT COUNT(*) AS total
            FROM ACTIVITIES
        `);

        // Student performance statistics
        const [results] = await db.query(`
            SELECT
                COUNT(DISTINCT CASE
                    WHEN ar.is_correct = 1
                    THEN q.activity_id
                END) AS completed_activities,

                COALESCE(SUM(p.points_earned), 0)
                    AS total_points,

                COUNT(*) AS total_attempts,

                COALESCE(SUM(ar.is_correct), 0)
                    AS correct_answers

            FROM ASSESSMENT_RESULTS ar

            JOIN QUIZZES q
                ON ar.quiz_id = q.id

            LEFT JOIN PERFORMANCE p
                ON ar.result_id = p.result_id

            WHERE ar.student_id = ?
        `, [studentId]);

        const stats = results[0];

        const totalActivities = Number(activities[0].total);
        const completedActivities = Number(stats.completed_activities);
        const totalPoints = Number(stats.total_points);
        const totalAttempts = Number(stats.total_attempts);
        const correctAnswers = Number(stats.correct_answers);

        // Calculate completion percentage
        const completionPercentage = totalActivities > 0
            ? (completedActivities / totalActivities) * 100
            : 0;

        // Calculate success rate
        const successRate = totalAttempts > 0
            ? (correctAnswers / totalAttempts) * 100
            : 0;

        // Progress over time
        const [progress] = await db.query(`
            SELECT
                DATE(ar.attempt_date) AS date,
                COUNT(*) AS attempts,
                SUM(ar.is_correct) AS correct_answers,
                COALESCE(SUM(p.points_earned), 0) AS points

            FROM ASSESSMENT_RESULTS ar

            LEFT JOIN PERFORMANCE p
                ON ar.result_id = p.result_id

            WHERE ar.student_id = ?

            GROUP BY DATE(ar.attempt_date)
            ORDER BY date ASC
        `, [studentId]);

        // Individual assessment history
        const [history] = await db.query(`
            SELECT
                ar.result_id,
                ar.quiz_id,
                ar.is_correct,
                COALESCE(p.points_earned, 0) AS points_earned,
                ar.attempt_date

            FROM ASSESSMENT_RESULTS ar

            LEFT JOIN PERFORMANCE p
                ON ar.result_id = p.result_id

            WHERE ar.student_id = ?

            ORDER BY ar.attempt_date DESC
        `, [studentId]);

        // Return complete performance report
        res.json({
            student_id: studentId,
            total_activities: totalActivities,
            completed_activities: completedActivities,
            total_points: totalPoints,
            completion_percentage: Number(
                completionPercentage.toFixed(2)
            ),
            total_attempts: totalAttempts,
            correct_answers: correctAnswers,
            success_rate: Number(successRate.toFixed(2)),
            progress_over_time: progress,
            assessment_history: history
        });

    } catch (error) {
        console.error(error);

        res.status(500).json({
            message: 'Failed to generate performance report'
        });
    }
});

// Record a new assessment result
router.post('/result', async (req, res) => {
    const { student_id, quiz_id, is_correct } = req.body || {};

    // Validate submitted data
    if (
        !Number.isSafeInteger(student_id) ||
        student_id <= 0 ||
        typeof quiz_id !== 'string' ||
        quiz_id.trim() === '' ||
        ![0, 1, true, false].includes(is_correct)
    ) {
        return res.status(400).json({
            message: 'Invalid assessment data'
        });
    }

    let connection;

    try {
        connection = await db.getConnection();

        await connection.beginTransaction();

        // Check whether the quiz exists
        const [quizzes] = await connection.query(
            'SELECT id FROM QUIZZES WHERE id = ?',
            [quiz_id]
        );

        if (quizzes.length === 0) {
            await connection.rollback();

            return res.status(404).json({
                message: 'Quiz not found'
            });
        }

        const correct = is_correct ? 1 : 0;
        const points = correct ? 10 : 0;

        // Save assessment result
        const [result] = await connection.query(`
            INSERT INTO ASSESSMENT_RESULTS
            (student_id, quiz_id, is_correct)
            VALUES (?, ?, ?)
        `, [student_id, quiz_id, correct]);

        // Save performance points
        await connection.query(`
            INSERT INTO PERFORMANCE
            (result_id, points_earned)
            VALUES (?, ?)
        `, [result.insertId, points]);

        await connection.commit();

        res.status(201).json({
            message: 'Assessment result recorded successfully',
            result_id: result.insertId,
            student_id: student_id,
            quiz_id: quiz_id,
            is_correct: correct,
            points_earned: points
        });

    } catch (error) {
        if (connection) {
            await connection.rollback();
        }

        console.error(error);

        res.status(500).json({
            message: 'Failed to record assessment result'
        });

    } finally {
        if (connection) {
            connection.release();
        }
    }
});

module.exports = router;