const AssessmentModel = require('../Models/AssessmentModel');
const LearningModel = require('../../Learning/Models/LearningModel');

class AssessmentService {

    // ==========================================
    // SUBMIT COMPLETED ASSESSMENT
    // ==========================================

    async submitAssessment(learnerId, assessmentData) {

        const {
            routine_id, 
            object_id,
            total_steps,
            total_taps,
            wrong_taps,
            duration_seconds,
            step_mistakes = {}
        } = assessmentData;

        // Validate numeric input
        const numericFields = {
            routine_id,
            object_id,
            total_steps,
            total_taps,
            wrong_taps,
            duration_seconds
        };

        for (const [field, value] of Object.entries(numericFields)) {
            if (
                value === undefined ||
                value === null ||
                value === '' ||
                !Number.isInteger(Number(value))
            ) {
                throw new Error(`Invalid ${field}.`);
            }
        }

        if (
            Number(learnerId) <= 0 ||
            Number(routine_id) <= 0 ||
            Number(object_id) <= 0 ||
            Number(total_steps) <= 0 ||
            Number(total_taps) < Number(total_steps) ||
            Number(wrong_taps) < 0 ||
            Number(wrong_taps) > Number(total_taps) ||
            Number(duration_seconds) < 0
        ) {
            throw new Error('Invalid assessment attempt data.');
        }

        // Validate step mistakes
        if (
            typeof step_mistakes !== 'object' ||
            step_mistakes === null ||
            Array.isArray(step_mistakes)
        ) {
            throw new Error('Invalid step mistakes data.');
        }

        for (const [stepNumber, mistakeCount] of Object.entries(step_mistakes)) {

            if (
                !/^[1-9]\d*$/.test(stepNumber) ||
                !Number.isInteger(Number(mistakeCount)) ||
                Number(mistakeCount) < 1
            ) {
                throw new Error('Invalid step mistakes data.');
            }
        }

        // Retrieve official routine and object information
        const routine = await LearningModel.getRoutineById(routine_id);

        if (!routine) {
            throw new Error('Routine not found.');
        }

        const object = await LearningModel.getObjectById(object_id);

        if (!object) {
            throw new Error('Learning object not found.');
        }

        // Ensure object belongs to the selected routine
        if (Number(object.routine_id) !== Number(routine_id)) {
            throw new Error('The selected object does not belong to this routine.');
        }

        // Validate actual learning steps
        const steps = await LearningModel.getStepsByObject(object_id);
        const actualTotalSteps = steps.length;

        if (
            actualTotalSteps < 1 ||
            Number(total_steps) !== actualTotalSteps
        ) {
            throw new Error('The submitted assessment steps are invalid.');
        }

        // Ensure mistake records refer to valid steps
        for (const stepNumber of Object.keys(step_mistakes)) {
            if (Number(stepNumber) > actualTotalSteps) {
                throw new Error('Invalid assessment step number.');
            }
        }

        // Calculate first-try correct steps
        const stepsWithMistakes = Object.values(step_mistakes)
            .filter(count => Number(count) > 0)
            .length;

        const firstTryCorrect = Math.max(
            0,
            actualTotalSteps - stepsWithMistakes
        );

        // Calculate score
        const score = Math.round(
            (firstTryCorrect / actualTotalSteps) * 100
        );

        // Prepare assessment record
        const newAssessment = {
            learner_id: Number(learnerId),
            routine_id: Number(routine_id),
            object_id: Number(object_id),
            score,
            correct_answers: firstTryCorrect,
            total_questions: actualTotalSteps,
            first_try_correct: firstTryCorrect,
            total_taps: Number(total_taps),
            wrong_taps: Number(wrong_taps),
            duration_seconds: Number(duration_seconds),
            assessment_date: new Date().toISOString().slice(0, 10),
            step_mistakes
        };

        // Save assessment
        const assessmentId =
            await AssessmentModel.createAssessmentAttempt(newAssessment);

        return {
            assessment_id: assessmentId,
            routine_name: routine.routine_name,
            object_name: object.object_name,
            score,
            correct_answers: firstTryCorrect,
            total_steps: actualTotalSteps,
            first_try_correct: firstTryCorrect,
            assessment_attempts: 1
        };
    }


    // ==========================================
    // GET LEARNER ASSESSMENT HISTORY
    // ==========================================

    async getAssessmentHistory(learnerId) {

        if (
            !Number.isInteger(Number(learnerId)) ||
            Number(learnerId) <= 0
        ) {
            throw new Error('Invalid learner ID.');
        }

        const assessments =
            await AssessmentModel.getAssessmentHistory(learnerId);

        // Attach step mistakes to each assessment
        const history = await Promise.all(
            assessments.map(async assessment => {

                const mistakes =
                    await AssessmentModel.getStepMistakes(
                        assessment.assessment_id
                    );

                return {
                    ...assessment,
                    step_mistakes: mistakes
                };
            })
        );

        return history;
    }

}

module.exports = new AssessmentService();
