
const { pool } = require('../../../Shared/Config/database');

class AssessmentModel {

    // ==========================================
    // SAVE ASSESSMENT ATTEMPT
    // ==========================================

    async createAssessmentAttempt(assessmentData) {

        const connection = await pool.getConnection();

        try {
            await connection.beginTransaction();

            const {
                learner_id,
                routine_id,
                object_id,
                score,
                correct_answers,
                total_questions,
                first_try_correct,
                total_taps,
                wrong_taps,
                duration_seconds,
                assessment_date,
                step_mistakes
            } = assessmentData;

            // INSERT ASSESSMENT ATTEMPT
            const [assessmentResult] = await connection.execute(
                `INSERT INTO assessment_attempts (
                    learner_id,
                    routine_id,
                    object_id,
                    score,
                    correct_answers,
                    total_questions,
                    first_try_correct,
                    total_taps,
                    wrong_taps,
                    duration_seconds,
                    assessment_date
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
                [
                    learner_id,
                    routine_id,
                    object_id,
                    score,
                    correct_answers,
                    total_questions,
                    first_try_correct,
                    total_taps,
                    wrong_taps,
                    duration_seconds,
                    assessment_date
                ]
            );

            const assessmentId = assessmentResult.insertId;

            // INSERT INDIVIDUAL STEP MISTAKES
            if (
                step_mistakes &&
                typeof step_mistakes === 'object' &&
                !Array.isArray(step_mistakes)
            ) {

                const mistakeEntries = Object.entries(step_mistakes)
                    .filter(([, count]) => Number(count) > 0)
                    .map(([stepNumber, count]) => [
                        assessmentId,
                        Number(stepNumber),
                        Number(count)
                    ]);

                if (mistakeEntries.length > 0) {
                    await connection.query(
                        `INSERT INTO assessment_step_mistakes (
                            assessment_id,
                            step_number,
                            mistake_count
                        ) VALUES ?`,
                        [mistakeEntries]
                    );
                }
            }

            // ==========================================
            // MARK LEARNING ROUTINE AS COMPLETED
            // ==========================================

            await connection.execute(
                `INSERT INTO learning_activity_progress (
                    learner_id,
                    routine_id,
                    status
                ) VALUES (?, ?, 'completed')
                ON DUPLICATE KEY UPDATE
                    status = 'completed',
                    completed_at = CURRENT_TIMESTAMP`,
                [
                    learner_id,
                    routine_id
                ]
            );

            // ==========================================
            // COMMIT TRANSACTION
            // ==========================================

            await connection.commit();

            return assessmentId;

        } catch (error) {

            await connection.rollback();
            throw error;

        } finally {
            connection.release();
        }
    }


    // ==========================================
    // GET LEARNER ASSESSMENT HISTORY
    // ==========================================

    async getAssessmentHistory(learnerId) {

        const [rows] = await pool.execute(
            `SELECT
                a.assessment_id,
                a.learner_id,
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
                a.status,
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


    // ==========================================
    // GET STEP MISTAKES FOR AN ATTEMPT
    // ==========================================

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

module.exports = new AssessmentModel();
