
const PerformanceModel = require('../Models/PerformanceModel');
const LearningModel = require('../../Learning/Models/LearningModel');

class PerformanceService {

    // GET TOTAL NUMBER OF ROUTINES
    async getRoutineCounts() {
        const dayparts = ['morning', 'afternoon', 'evening', 'night'];

        const counts = {};

        for (const period of dayparts) {
            const routines = await LearningModel.getRoutinesByDaypart(period);
            counts[period] = routines.length;
        }

        return counts;
    }

    // CALCULATE BASIC LEARNER PERFORMANCE
    async getLearnerSummary(learnerId, routineCounts) {
        const [assessments, activities] = await Promise.all([
            PerformanceModel.getAssessmentHistory(learnerId),
            PerformanceModel.getActivityProgress(learnerId)
        ]);

        const completedActivities = activities.length;

        const totalActivities = Object.values(routineCounts)
            .reduce((total, count) => total + count, 0);

        const averageScore = assessments.length > 0
            ? Math.round(
                assessments.reduce(
                    (sum, item) => sum + Number(item.score), 0
                ) / assessments.length
            )
            : 0;

        return {
            completed_activities: completedActivities,
            total_activities: totalActivities,
            assessment_attempts: assessments.length,
            average_score: averageScore
        };
    }

    // GET ALL LEARNERS ASSIGNED TO A TEACHER
    async getStudentsByTeacher(teacherId) {
        const students = await PerformanceModel.getStudentsByTeacher(teacherId);
        const routineCounts = await this.getRoutineCounts();

        const studentResults = await Promise.all(
            students.map(async student => {
                const performance = await this.getLearnerSummary(
                    student.user_id,
                    routineCounts
                );

                return {
                    id: student.user_id,
                    name: student.name,
                    email: student.email,
                    performance
                };
            })
        );

        return studentResults;
    }

    // GET DETAILED PERFORMANCE FOR ONE LEARNER
    async getStudentPerformance(teacherId, learnerId) {

        const student = await PerformanceModel.getStudentByTeacher(
            teacherId,
            learnerId
        );

        if (!student) {
            throw new Error('Student not found or not assigned to this teacher.');
        }

        const [assessments, activities, routineCounts] = await Promise.all([
            PerformanceModel.getAssessmentHistory(learnerId),
            PerformanceModel.getActivityProgress(learnerId),
            this.getRoutineCounts()
        ]);

        // RETRIEVE MISTAKE DETAILS FOR EVERY ASSESSMENT
        const assessmentHistory = await Promise.all(
            assessments.map(async assessment => {
                const mistakes = await PerformanceModel.getStepMistakes(
                    assessment.assessment_id
                );

                return {
                    id: assessment.assessment_id,
                    routine_id: assessment.routine_id,
                    routine_name: assessment.routine_name,
                    object_id: assessment.object_id,
                    object_name: assessment.object_name,
                    period: assessment.daypart_name,
                    date: assessment.assessment_date,
                    score: Number(assessment.score),
                    correct_answers: assessment.correct_answers,
                    total_questions: assessment.total_questions,
                    first_try_correct: assessment.first_try_correct,
                    total_taps: assessment.total_taps,
                    wrong_taps: assessment.wrong_taps,
                    duration_seconds: assessment.duration_seconds,
                    step_mistakes: mistakes,
                    status: 'completed'
                };
            })
        );

        // OVERALL PERFORMANCE CALCULATIONS
        const assessmentCount = assessmentHistory.length;

        const totalWrongTaps = assessmentHistory.reduce(
            (sum, item) => sum + Number(item.wrong_taps), 0
        );

        const totalFirstTryCorrect = assessmentHistory.reduce(
            (sum, item) => sum + Number(item.first_try_correct), 0
        );

        const totalQuestions = assessmentHistory.reduce(
            (sum, item) => sum + Number(item.total_questions), 0
        );

        const totalDuration = assessmentHistory.reduce(
            (sum, item) => sum + Number(item.duration_seconds), 0
        );

        const averageDuration = assessmentCount > 0
            ? Math.round(totalDuration / assessmentCount)
            : 0;

        const firstTryPercentage = totalQuestions > 0
            ? Math.round((totalFirstTryCorrect / totalQuestions) * 100)
            : 0;

        const averageScore = assessmentCount > 0
            ? Math.round(
                assessmentHistory.reduce(
                    (sum, item) => sum + item.score, 0
                ) / assessmentCount
            )
            : 0;

        // COMPLETED ROUTINE COUNTS BY DAYPART
        const routines = {};

        for (const period of Object.keys(routineCounts)) {
            const completed = activities.filter(
                activity => activity.daypart_name === period
            ).length;

            routines[period] = {
                completed,
                total: routineCounts[period]
            };
        }

        // PERFORMANCE ANALYSIS BY DAYPART
        const daypartAnalysis = Object.entries(routines).map(
            ([period, progress]) => {

                const periodAssessments = assessmentHistory.filter(
                    item => item.period === period
                );

                const periodAverage = periodAssessments.length > 0
                    ? Math.round(
                        periodAssessments.reduce(
                            (sum, item) => sum + item.score, 0
                        ) / periodAssessments.length
                    )
                    : null;

                const wrongTaps = periodAssessments.reduce(
                    (sum, item) => sum + Number(item.wrong_taps), 0
                );

                return {
                    period,
                    label: period.charAt(0).toUpperCase() + period.slice(1),
                    routines_completed: progress.completed,
                    total_routines: progress.total,
                    completion_percentage: progress.total > 0
                        ? Math.round(
                            (progress.completed / progress.total) * 100
                        )
                        : 0,
                    assessment_attempts: periodAssessments.length,
                    average_score: periodAverage,
                    wrong_taps: wrongTaps
                };
            }
        );

        const assessedDayparts = daypartAnalysis.filter(
            item => item.average_score !== null
        );

        const weakestDaypart = assessedDayparts.length > 0
            ? assessedDayparts.reduce((weakest, current) =>
                current.average_score < weakest.average_score
                    ? current
                    : weakest
            )
            : null;

        // GROUP ASSESSMENT RESULTS BY ROUTINE AND OBJECT
        const routineGroups = {};

        for (const assessment of assessmentHistory) {
            const key = `${assessment.routine_id}_${assessment.object_id}`;

            if (!routineGroups[key]) {
                routineGroups[key] = {
                    routine_id: assessment.routine_id,
                    routine_name: assessment.routine_name,
                    object_id: assessment.object_id,
                    object_name: assessment.object_name,
                    period: assessment.period,
                    attempts: 0,
                    total_score: 0,
                    wrong_taps: 0,
                    steps_with_mistakes: 0
                };
            }

            const group = routineGroups[key];

            group.attempts++;
            group.total_score += assessment.score;
            group.wrong_taps += Number(assessment.wrong_taps);
            group.steps_with_mistakes += assessment.step_mistakes.length;
        }

        const routineWeaknesses = Object.values(routineGroups)
            .map(item => ({
                ...item,
                average_score: Math.round(
                    item.total_score / item.attempts
                )
            }))
            .sort((a, b) => a.average_score - b.average_score);

        // ANALYSE FREQUENTLY MISTAKEN LEARNING STEPS
        const stepGroups = {};

        for (const assessment of assessmentHistory) {

            // Count every step included in this assessment,
            // even when the learner answered it correctly.
            const totalSteps = Number(assessment.total_questions);

            for (let stepNumber = 1; stepNumber <= totalSteps; stepNumber++) {

                if (!stepGroups[stepNumber]) {
                    stepGroups[stepNumber] = {
                        step_number: stepNumber,
                        mistake_count: 0,
                        assessment_count: 0
                    };
                }

                stepGroups[stepNumber].assessment_count++;
            }

            // Add the actual mistakes recorded for each step.
            for (const mistake of assessment.step_mistakes) {
                const stepNumber = Number(mistake.step_number);

                if (stepGroups[stepNumber]) {
                    stepGroups[stepNumber].mistake_count +=
                        Number(mistake.mistake_count);
                }
            }
        }

        // Only return steps where at least one mistake occurred.
        const stepWeaknesses = Object.values(stepGroups)
            .filter(item => item.mistake_count > 0)
            .sort((a, b) => b.mistake_count - a.mistake_count);

        // GENERATE SUGGESTED TEACHING ACTIONS
        const recommendations = [];

        if (assessmentCount === 0) {
            recommendations.push({
                title: 'Assessment data not available',
                description: 'Encourage the learner to complete an assessment.'
            });
        } else {

            if (weakestDaypart) {
                recommendations.push({
                    title: 'Focus on ' + weakestDaypart.label,
                    description:
                        'Provide additional practice during the ' +
                        weakestDaypart.period + ' learning period.'
                });
            }

            if (routineWeaknesses.length > 0) {
                const weakestRoutine = routineWeaknesses[0];

                recommendations.push({
                    title: 'Reinforce ' + weakestRoutine.object_name,
                    description:
                        'Provide more practice for ' +
                        weakestRoutine.routine_name +
                        ' and the object ' +
                        weakestRoutine.object_name + '.'
                });
            }

            if (stepWeaknesses.length > 0) {
                recommendations.push({
                    title: 'Review frequently mistaken steps',
                    description:
                        'Provide additional guidance for Step ' +
                        stepWeaknesses[0].step_number + '.'
                });
            } else {
                recommendations.push({
                    title: 'Reinforce learning',
                    description:
                        'Continue practising the learned routines to maintain progress.'
                });
            }
        }

        // FINAL RESPONSE FOR THE TEACHER DASHBOARD
        return {
            student: {
                id: student.user_id,
                name: student.name,
                email: student.email
            },

            performance: {
                completed_activities: activities.length,
                total_activities: Object.values(routineCounts)
                    .reduce((sum, count) => sum + count, 0),
                assessment_attempts: assessmentCount,
                average_score: averageScore,
                routines,
                assessment_history: assessmentHistory,
                activity_history: activities.map(activity => ({
                    routine_id: activity.routine_id,
                    routine_name: activity.routine_name,
                    period: activity.daypart_name,
                    date: activity.completed_at,
                    status: activity.status
                }))
            },

            totalWrongTaps,
            totalQuestions,
            totalFirstTryCorrect,
            averageDuration,
            firstTryPercentage,
            daypartAnalysis,
            weakestDaypart,
            routineWeaknesses,
            stepWeaknesses,
            recommendations
        };
    }
}

module.exports = new PerformanceService();
