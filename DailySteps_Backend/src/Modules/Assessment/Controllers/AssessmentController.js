
const AssessmentService = require('../Services/AssessmentService');

class AssessmentController {

    // ==========================================
    // SUBMIT COMPLETED ASSESSMENT
    // ==========================================

    async submitAssessment(req, res) {

        try {

            // Only learners can submit assessments
            if (req.user.role !== 'learner') {
                return res.status(403).json({
                    success: false,
                    message: 'Only learners can submit assessment results.'
                });
            }

            const learnerId = req.user.user_id;

            const result = await AssessmentService.submitAssessment(
                learnerId,
                req.body
            );

            return res.status(201).json({
                success: true,
                message: 'Assessment result saved successfully.',
                data: result
            });

        } catch (error) {

            console.error('Submit Assessment Error:', error.message);

            const statusCode =
                error.message.includes('not found') ? 404 : 400;

            return res.status(statusCode).json({
                success: false,
                message: error.message
            });
        }
    }


    // ==========================================
    // GET LEARNER ASSESSMENT HISTORY
    // ==========================================

    async getAssessmentHistory(req, res) {

        try {

            // Only learners can access their own assessment history
            if (req.user.role !== 'learner') {
                return res.status(403).json({
                    success: false,
                    message: 'Only learners can access assessment history.'
                });
            }

            const learnerId = req.user.user_id;

            const history =
                await AssessmentService.getAssessmentHistory(learnerId);

            return res.status(200).json({
                success: true,
                message: 'Assessment history retrieved successfully.',
                data: history
            });

        } catch (error) {

            console.error('Assessment History Error:', error.message);

            return res.status(500).json({
                success: false,
                message: 'Unable to retrieve assessment history.'
            });
        }
    }

}

module.exports = new AssessmentController();
