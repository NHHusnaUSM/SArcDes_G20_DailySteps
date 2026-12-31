
const express = require('express');

const router = express.Router();

const LearningController = require('../Controllers/LearningController');
const { verifyToken } = require('../../Authentication/Middleware/AuthenticationMiddleware');

// ==========================================
// PROTECTED LEARNING ROUTES
// ==========================================

// Get all dayparts
router.get(
    '/dayparts',
    verifyToken,
    (req, res) => LearningController.getAllDayparts(req, res)
);

// Get routines by daypart
router.get(
    '/dayparts/:daypartName/routines',
    verifyToken,
    (req, res) => LearningController.getRoutinesByDaypart(req, res)
);

// Get routine details
router.get(
    '/routines/:routineId',
    verifyToken,
    (req, res) => LearningController.getRoutineById(req, res)
);

// Get objects by routine
router.get(
    '/routines/:routineId/objects',
    verifyToken,
    (req, res) => LearningController.getObjectsByRoutine(req, res)
);

// Get object details
router.get(
    '/objects/:objectId',
    verifyToken,
    (req, res) => LearningController.getObjectById(req, res)
);

// Get learning steps by object
router.get(
    '/objects/:objectId/steps',
    verifyToken,
    (req, res) => LearningController.getStepsByObject(req, res)
);

module.exports = router;
