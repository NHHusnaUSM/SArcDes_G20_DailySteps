
require('dotenv').config();

const fs = require('fs');
const path = require('path');

const { pool } = require('../src/Shared/Config/database');

// ==========================================
// JSON FILE LOCATION
// ==========================================

const jsonPath = path.resolve(
    __dirname,
    '../../DailySteps_Frontend_updated/storage/app/dummy/daily_routines.json'
);

// ==========================================
// IMPORT LEARNING DATA
// ==========================================

const importLearningData = async () => {
    let connection;

    try {
        console.log('====================================');
        console.log('   DAILY STEPS LEARNING DATA IMPORT');
        console.log('====================================');

        // Check environment variables
        if (!process.env.DB_USER || !process.env.DB_NAME) {
            throw new Error(
                'Database configuration missing. Please check your .env file.'
            );
        }

        // Check JSON file
        if (!fs.existsSync(jsonPath)) {
            throw new Error(`JSON file not found: ${jsonPath}`);
        }

        // Read JSON data
        const rawData = fs.readFileSync(jsonPath, 'utf8');
        const learningData = JSON.parse(rawData);

        connection = await pool.getConnection();

        await connection.beginTransaction();

        let routineCount = 0;
        let objectCount = 0;
        let stepCount = 0;

        // ==========================================
        // PROCESS EACH DAYPART
        // ==========================================

        for (const [daypartName, routines] of Object.entries(learningData)) {

            console.log(`\nProcessing: ${daypartName}`);

            const [daypartRows] = await connection.execute(
                `SELECT daypart_id
                 FROM learning_dayparts
                 WHERE daypart_name = ?`,
                [daypartName]
            );

            if (daypartRows.length === 0) {
                throw new Error(
                    `Daypart "${daypartName}" does not exist in the database.`
                );
            }

            const daypartId = daypartRows[0].daypart_id;

            // ==========================================
            // PROCESS ROUTINES
            // ==========================================

            for (const routine of routines) {

                await connection.execute(
                    `INSERT INTO learning_routines
                    (
                        routine_id,
                        daypart_id,
                        routine_name,
                        description,
                        icon,
                        animation_path,
                        audio_path
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                        daypart_id = VALUES(daypart_id),
                        routine_name = VALUES(routine_name),
                        description = VALUES(description),
                        icon = VALUES(icon),
                        animation_path = VALUES(animation_path),
                        audio_path = VALUES(audio_path)`,
                    [
                        routine.id,
                        daypartId,
                        routine.name,
                        routine.description || null,
                        routine.icon || null,
                        routine.animation || null,
                        routine.audio || null
                    ]
                );

                routineCount++;

                console.log(`  Routine: ${routine.name}`);

                // ==========================================
                // PROCESS OBJECTS
                // ==========================================

                for (const object of (routine.objects || [])) {

                    await connection.execute(
                        `INSERT INTO learning_objects
                        (
                            object_id,
                            routine_id,
                            object_name,
                            image_path,
                            animation_path,
                            audio_path,
                            description
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE
                            routine_id = VALUES(routine_id),
                            object_name = VALUES(object_name),
                            image_path = VALUES(image_path),
                            animation_path = VALUES(animation_path),
                            audio_path = VALUES(audio_path),
                            description = VALUES(description)`,
                        [
                            object.id,
                            routine.id,
                            object.name,
                            object.image || null,
                            object.animation || null,
                            object.audio || null,
                            object.description || null
                        ]
                    );

                    objectCount++;

                    // ==========================================
                    // PROCESS LEARNING STEPS
                    // ==========================================

                    for (const step of (object.steps || [])) {

                        await connection.execute(
                            `INSERT INTO learning_steps
                            (
                                object_id,
                                step_number,
                                instruction,
                                image_path,
                                animation_path,
                                audio_path
                            )
                            VALUES (?, ?, ?, ?, ?, ?)
                            ON DUPLICATE KEY UPDATE
                                instruction = VALUES(instruction),
                                image_path = VALUES(image_path),
                                animation_path = VALUES(animation_path),
                                audio_path = VALUES(audio_path)`,
                            [
                                object.id,
                                step.step,
                                step.instruction,
                                step.image || null,
                                step.animation || null,
                                step.audio || null
                            ]
                        );

                        stepCount++;
                    }
                }
            }
        }

        // ==========================================
        // COMMIT TRANSACTION
        // ==========================================

        await connection.commit();

        console.log('\n====================================');
        console.log('   IMPORT COMPLETED SUCCESSFULLY!');
        console.log('====================================');
        console.log(`Dayparts: ${Object.keys(learningData).length}`);
        console.log(`Routines: ${routineCount}`);
        console.log(`Objects: ${objectCount}`);
        console.log(`Learning Steps: ${stepCount}`);
        console.log('====================================');

    } catch (error) {

        if (connection) {
            await connection.rollback();
        }

        console.error('\nLEARNING DATA IMPORT FAILED!');
        console.error(error.message);

    } finally {

        if (connection) {
            connection.release();
        }

        await pool.end();
    }
};

// ==========================================
// RUN IMPORT
// ==========================================

importLearningData();
