
const PerformanceService = require('../Services/PerformanceService');

class PerformanceController {

    // GET ALL LEARNERS ASSIGNED TO THE LOGGED-IN TEACHER
    async getStudents(req, res) {
        try {
            if (req.user.role !== 'teacher') {
                return res.status(403).json({
                    success: false,
                    message: 'Only teachers can access the student list.'
                });
            }

            const teacherId = req.user.user_id;

            const students = await PerformanceService.getStudentsByTeacher(
                teacherId
            );

            return res.status(200).json({
                success: true,
                message: 'Students retrieved successfully.',
                data: students
            });

        } catch (error) {
            console.error('Get Students Error:', error.message);

            return res.status(500).json({
                success: false,
                message: 'Unable to retrieve students.'
            });
        }
    }

    // GET DETAILED PERFORMANCE OF ONE LEARNER
    async getStudentPerformance(req, res) {
        try {
            if (req.user.role !== 'teacher') {
                return res.status(403).json({
                    success: false,
                    message: 'Only teachers can access student performance.'
                });
            }

            const teacherId = req.user.user_id;
            const learnerId = Number(req.params.learnerId);

            if (!Number.isInteger(learnerId) || learnerId <= 0) {
                return res.status(400).json({
                    success: false,
                    message: 'Invalid learner ID.'
                });
            }

            const performance =
                await PerformanceService.getStudentPerformance(
                    teacherId,
                    learnerId
                );

            return res.status(200).json({
                success: true,
                message: 'Student performance retrieved successfully.',
                data: performance
            });

        } catch (error) {
            console.error('Get Student Performance Error:', error.message);

            const statusCode = error.message.includes('Student not found')
                ? 404
                : 500;

            return res.status(statusCode).json({
                success: false,
                message: error.message.includes('Student not found')
                    ? error.message
                    : 'Unable to retrieve student performance.'
            });
        }
    }
}

module.exports = new PerformanceController();
