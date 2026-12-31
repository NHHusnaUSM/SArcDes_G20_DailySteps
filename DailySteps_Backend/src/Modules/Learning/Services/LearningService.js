
const LearningModel = require('../Models/LearningModel');

class LearningService {

    // ==========================================
    // GET ALL DAYPARTS
    // ==========================================

    async getAllDayparts() {
        return await LearningModel.getAllDayparts();
    }

    // ==========================================
    // GET ROUTINES BY DAYPART
    // ==========================================

    async getRoutinesByDaypart(daypartName) {

        const validDayparts = [
            'morning',
            'afternoon',
            'evening',
            'night'
        ];

        const normalizedDaypart = daypartName.toLowerCase();

        if (!validDayparts.includes(normalizedDaypart)) {
            throw new Error('Invalid daypart selected.');
        }

        return await LearningModel.getRoutinesByDaypart(
            normalizedDaypart
        );
    }

    // ==========================================
    // GET OBJECTS BY ROUTINE
    // ==========================================

    async getObjectsByRoutine(routineId) {

        if (!Number.isInteger(Number(routineId)) || Number(routineId) <= 0) {
            throw new Error('Invalid routine ID.');
        }

        const routine = await LearningModel.getRoutineById(routineId);

        if (!routine) {
            throw new Error('Routine not found.');
        }

        return await LearningModel.getObjectsByRoutine(routineId);
    }

    // ==========================================
    // GET LEARNING STEPS BY OBJECT
    // ==========================================

    async getStepsByObject(objectId) {

        if (!Number.isInteger(Number(objectId)) || Number(objectId) <= 0) {
            throw new Error('Invalid object ID.');
        }

        const object = await LearningModel.getObjectById(objectId);

        if (!object) {
            throw new Error('Learning object not found.');
        }

        return await LearningModel.getStepsByObject(objectId);
    }

    // ==========================================
    // GET OBJECT DETAILS
    // ==========================================

    async getObjectById(objectId) {

        if (!Number.isInteger(Number(objectId)) || Number(objectId) <= 0) {
            throw new Error('Invalid object ID.');
        }

        const object = await LearningModel.getObjectById(objectId);

        if (!object) {
            throw new Error('Learning object not found.');
        }

        return object;
    }

    // ==========================================
    // GET ROUTINE DETAILS
    // ==========================================

    async getRoutineById(routineId) {

        if (!Number.isInteger(Number(routineId)) || Number(routineId) <= 0) {
            throw new Error('Invalid routine ID.');
        }

        const routine = await LearningModel.getRoutineById(routineId);

        if (!routine) {
            throw new Error('Routine not found.');
        }

        return routine;
    }

}

module.exports = new LearningService();
