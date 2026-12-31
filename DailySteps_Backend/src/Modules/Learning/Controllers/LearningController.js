
const LearningService = require('../Services/LearningService');

class LearningController {

    // ==========================================
    // GET ALL DAYPARTS
    // ==========================================

    async getAllDayparts(req, res) {
        try {
            const dayparts = await LearningService.getAllDayparts();

            return res.status(200).json({
                success: true,
                message: 'Dayparts retrieved successfully.',
                data: dayparts
            });

        } catch (error) {
            console.error('Get dayparts error:', error.message);

            return res.status(500).json({
                success: false,
                message: 'Unable to retrieve dayparts.'
            });
        }
    }

    // ==========================================
    // GET ROUTINES BY DAYPART
    // ==========================================

    async getRoutinesByDaypart(req, res) {
        try {
            const { daypartName } = req.params;

            const routines =
                await LearningService.getRoutinesByDaypart(daypartName);

            return res.status(200).json({
                success: true,
                message: 'Daily routines retrieved successfully.',
                data: routines
            });

        } catch (error) {
            console.error('Get routines error:', error.message);

            const statusCode = error.message.includes('Invalid')
                ? 400
                : 500;

            return res.status(statusCode).json({
                success: false,
                message: statusCode === 400
                    ? error.message
                    : 'Unable to retrieve daily routines.'
            });
        }
    }

    // ==========================================
    // GET OBJECTS BY ROUTINE
    // ==========================================

    async getObjectsByRoutine(req, res) {
        try {
            const { routineId } = req.params;

            const objects =
                await LearningService.getObjectsByRoutine(routineId);

            return res.status(200).json({
                success: true,
                message: 'Learning objects retrieved successfully.',
                data: objects
            });

        } catch (error) {
            console.error('Get learning objects error:', error.message);

            const statusCode = error.message.includes('Invalid')
                ? 400
                : error.message.includes('not found')
                    ? 404
                    : 500;

            return res.status(statusCode).json({
                success: false,
                message: statusCode === 500
                    ? 'Unable to retrieve learning objects.'
                    : error.message
            });
        }
    }

    // ==========================================
    // GET LEARNING STEPS BY OBJECT
    // ==========================================

    async getStepsByObject(req, res) {
        try {
            const { objectId } = req.params;

            const steps =
                await LearningService.getStepsByObject(objectId);

            return res.status(200).json({
                success: true,
                message: 'Learning steps retrieved successfully.',
                data: steps
            });

        } catch (error) {
            console.error('Get learning steps error:', error.message);

            const statusCode = error.message.includes('Invalid')
                ? 400
                : error.message.includes('not found')
                    ? 404
                    : 500;

            return res.status(statusCode).json({
                success: false,
                message: statusCode === 500
                    ? 'Unable to retrieve learning steps.'
                    : error.message
            });
        }
    }

    // ==========================================
    // GET OBJECT DETAILS
    // ==========================================

    async getObjectById(req, res) {
        try {
            const { objectId } = req.params;

            const object =
                await LearningService.getObjectById(objectId);

            return res.status(200).json({
                success: true,
                message: 'Learning object retrieved successfully.',
                data: object
            });

        } catch (error) {
            console.error('Get object details error:', error.message);

            const statusCode = error.message.includes('Invalid')
                ? 400
                : error.message.includes('not found')
                    ? 404
                    : 500;

            return res.status(statusCode).json({
                success: false,
                message: statusCode === 500
                    ? 'Unable to retrieve learning object.'
                    : error.message
            });
        }
    }

    // ==========================================
    // GET ROUTINE DETAILS
    // ==========================================

    async getRoutineById(req, res) {
        try {
            const { routineId } = req.params;

            const routine =
                await LearningService.getRoutineById(routineId);

            return res.status(200).json({
                success: true,
                message: 'Routine retrieved successfully.',
                data: routine
            });

        } catch (error) {
            console.error('Get routine details error:', error.message);

            const statusCode = error.message.includes('Invalid')
                ? 400
                : error.message.includes('not found')
                    ? 404
                    : 500;

            return res.status(statusCode).json({
                success: false,
                message: statusCode === 500
                    ? 'Unable to retrieve routine.'
                    : error.message
            });
        }
    }

}

module.exports = new LearningController();
