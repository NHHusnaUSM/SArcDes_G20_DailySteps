
const { pool } = require('../../../Shared/Config/database');

class AuthenticationModel {

    async findUserByEmail(email) {
        const [rows] = await pool.execute(
            'SELECT * FROM users WHERE email = ?',
            [email]
        );

        return rows[0] || null;
    }

    async findUserById(userId) {
        const [rows] = await pool.execute(
            'SELECT * FROM users WHERE user_id = ?',
            [userId]
        );

        return rows[0] || null;
    }

    async createUser(name, email, password, role) {
        const [result] = await pool.execute(
            `INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, ?)`,
            [name, email, password, role]
        );

        return result.insertId;
    }

    async getTeachers() {
        const [rows] = await pool.execute(
            `SELECT user_id, name, email
             FROM users
             WHERE role = 'teacher'
             ORDER BY name ASC`
        );

        return rows;
    }

    async createLearnerWithAssignmentAndDisabilities(
        name,
        email,
        password,
        teacherId,
        disabilityTypes
    ) {
        const connection = await pool.getConnection();

        try {
            await connection.beginTransaction();

            // Create learner account
            const [userResult] = await connection.execute(
                `INSERT INTO users (name, email, password, role)
                 VALUES (?, ?, ?, 'learner')`,
                [name, email, password]
            );

            const learnerId = userResult.insertId;

            // Assign learner to teacher
            await connection.execute(
                `INSERT INTO teacher_learner (learner_id, teacher_id)
                 VALUES (?, ?)`,
                [learnerId, teacherId]
            );

            // Save disability types
            if (Array.isArray(disabilityTypes) && disabilityTypes.length > 0) {
                const values = disabilityTypes.map(type => [
                    learnerId,
                    type
                ]);

                await connection.query(
                    `INSERT INTO learner_disabilities
                     (learner_id, disability_type)
                     VALUES ?`,
                    [values]
                );
            }

            await connection.commit();

            return learnerId;

        } catch (error) {
            await connection.rollback();
            throw error;

        } finally {
            connection.release();
        }
    }
}

module.exports = new AuthenticationModel();
