
const { pool } = require('../../../Shared/Config/database');

class PerformanceModel {

    // GET ALL LEARNERS ASSIGNED TO A TEACHER
    async getStudentsByTeacher(teacherId) {
        const [rows] = await pool.execute(
            `SELECT
                u.user_id,
                u.name,
                u.email
             FROM teacher_learner tl
             INNER JOIN users u
                ON tl.learner_id = u.user_id
             WHERE tl.teacher_id = ?
             ORDER BY u.name ASC`,
            [teacherId]
        );

        return rows;
    }

    // GET ONE LEARNER ASSIGNED TO A TEACHER
    async getStudentByTeacher(teacherId, learnerId) {
        const [rows] = await pool.execute(
            `SELECT
                u.user_id,
                u.name,
                u.email
             FROM teacher_learner tl
             INNER JOIN users u
                ON tl.learner_id = u.user_id
             WHERE tl.teacher_id = ?
               AND tl.learner_id = ?
               AND u.role = 'learner'`,
            [teacherId, learnerId]
        );

        return rows[0] || null;
    }

    // GET LEARNER ACTIVITY PROGRESS
    async getActivityProgress(learnerId) {
        const [rows] = await pool.execute(
            `SELECT
                p.progress_id,
                p.routine_id,
                r.routine_name,
                d.daypart_name,
                p.status,
                p.completed_at
             FROM learning_activity_progress p
             INNER JOIN learning_routines r
                ON p.routine_id = r.routine_id
             INNER JOIN learning_dayparts d
                ON r.daypart_id = d.daypart_id
             WHERE p.learner_id = ?
             ORDER BY p.completed_at DESC`,
            [learnerId]
        );

        return rows;
    }

    // GET LEARNER ASSESSMENT HISTORY
    async getAssessmentHistory(learnerId) {
        const [rows] = await pool.execute(
            `SELECT
                a.assessment_id,
                a.routine_id,
                r.routine_name,
                a.object_id,
                o.object_name,
                d.daypart_name,
                a.score,
                a.correct_answers,
                a.total_questions,
                a.first_try_correct,
                a.total_taps,
                a.wrong_taps,
                a.duration_seconds,
                a.assessment_date,
                a.created_at
             FROM assessment_attempts a
             INNER JOIN learning_routines r
                ON a.routine_id = r.routine_id
             INNER JOIN learning_objects o
                ON a.object_id = o.object_id
             INNER JOIN learning_dayparts d
                ON r.daypart_id = d.daypart_id
             WHERE a.learner_id = ?
             ORDER BY a.created_at DESC`,
            [learnerId]
        );

        return rows;
    }

    // GET ASSESSMENT STEP MISTAKES
    async getStepMistakes(assessmentId) {
        const [rows] = await pool.execute(
            `SELECT
                step_number,
                mistake_count
             FROM assessment_step_mistakes
             WHERE assessment_id = ?
             ORDER BY step_number ASC`,
            [assessmentId]
        );

        return rows;
    }
}

module.exports = new PerformanceModel();
