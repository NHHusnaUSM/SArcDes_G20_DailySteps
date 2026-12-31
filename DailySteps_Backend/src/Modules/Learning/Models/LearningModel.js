
const { pool } = require('../../../Shared/Config/database');

class LearningModel {

    // ==========================================
    // GET ALL DAYPARTS
    // ==========================================

    async getAllDayparts() {
        const [rows] = await pool.execute(
            `SELECT
                daypart_id,
                daypart_name
             FROM learning_dayparts
             ORDER BY daypart_id ASC`
        );

        return rows;
    }

    // ==========================================
    // GET ROUTINES BY DAYPART
    // ==========================================

    async getRoutinesByDaypart(daypartName) {
        const [rows] = await pool.execute(
            `SELECT
                r.routine_id,
                r.daypart_id,
                d.daypart_name,
                r.routine_name,
                r.description,
                r.icon,
                r.animation_path,
                r.audio_path
             FROM learning_routines r
             INNER JOIN learning_dayparts d
                ON r.daypart_id = d.daypart_id
             WHERE d.daypart_name = ?
             ORDER BY r.routine_id ASC`,
            [daypartName]
        );

        return rows;
    }

    // ==========================================
    // GET OBJECTS BY ROUTINE
    // ==========================================

    async getObjectsByRoutine(routineId) {
        const [rows] = await pool.execute(
            `SELECT
                object_id,
                routine_id,
                object_name,
                image_path,
                animation_path,
                audio_path,
                description
             FROM learning_objects
             WHERE routine_id = ?
             ORDER BY object_id ASC`,
            [routineId]
        );

        return rows;
    }

    // ==========================================
    // GET LEARNING STEPS BY OBJECT
    // ==========================================

    async getStepsByObject(objectId) {
        const [rows] = await pool.execute(
            `SELECT
                step_id,
                object_id,
                step_number,
                instruction,
                image_path,
                animation_path,
                audio_path
             FROM learning_steps
             WHERE object_id = ?
             ORDER BY step_number ASC`,
            [objectId]
        );

        return rows;
    }

    // ==========================================
    // GET OBJECT WITH ITS ROUTINE
    // ==========================================

    async getObjectById(objectId) {
        const [rows] = await pool.execute(
            `SELECT
                o.object_id,
                o.routine_id,
                o.object_name,
                o.image_path,
                o.animation_path,
                o.audio_path,
                o.description,
                r.routine_name,
                d.daypart_name
             FROM learning_objects o
             INNER JOIN learning_routines r
                ON o.routine_id = r.routine_id
             INNER JOIN learning_dayparts d
                ON r.daypart_id = d.daypart_id
             WHERE o.object_id = ?`,
            [objectId]
        );

        return rows[0] || null;
    }

    // ==========================================
    // GET ROUTINE BY ID
    // ==========================================

    async getRoutineById(routineId) {
        const [rows] = await pool.execute(
            `SELECT
                r.routine_id,
                r.daypart_id,
                r.routine_name,
                r.description,
                r.icon,
                r.animation_path,
                r.audio_path,
                d.daypart_name
             FROM learning_routines r
             INNER JOIN learning_dayparts d
                ON r.daypart_id = d.daypart_id
             WHERE r.routine_id = ?`,
            [routineId]
        );

        return rows[0] || null;
    }

}

module.exports = new LearningModel();
