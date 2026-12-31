
const AuthenticationService = require('../Services/AuthenticationService');

class AuthenticationController {

    // ==========================================
    // TEACHER REGISTRATION
    // ==========================================

    async registerTeacher(req, res) {
        try {
            const { name, email, password } = req.body;

            if (!name || !email || !password) {
                return res.status(400).json({
                    success: false,
                    message: 'Name, email and password are required.'
                });
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                return res.status(400).json({
                    success: false,
                    message: 'Please provide a valid email address.'
                });
            }

            if (password.length < 8) {
                return res.status(400).json({
                    success: false,
                    message: 'Password must be at least 8 characters.'
                });
            }

            const result = await AuthenticationService.registerTeacher({
                name: name.trim(),
                email: email.trim().toLowerCase(),
                password
            });

            return res.status(201).json({
                success: true,
                message: 'Teacher registered successfully.',
                data: result
            });

        } catch (error) {
            return res.status(400).json({
                success: false,
                message: error.message
            });
        }
    }

    // ==========================================
    // LEARNER REGISTRATION
    // ==========================================

    async registerLearner(req, res) {
        try {
            const {
                name,
                email,
                password,
                teacher_id,
                disability_types
            } = req.body;

            if (!name || !email || !password || !teacher_id) {
                return res.status(400).json({
                    success: false,
                    message: 'Name, email, password and teacher are required.'
                });
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                return res.status(400).json({
                    success: false,
                    message: 'Please provide a valid email address.'
                });
            }

            if (password.length < 8) {
                return res.status(400).json({
                    success: false,
                    message: 'Password must be at least 8 characters.'
                });
            }

            if (
                !Number.isInteger(Number(teacher_id)) ||
                Number(teacher_id) <= 0
            ) {
                return res.status(400).json({
                    success: false,
                    message: 'Please select a valid teacher.'
                });
            }

            if (
                disability_types !== undefined &&
                (
                    !Array.isArray(disability_types) ||
                    !disability_types.every(
                        type => typeof type === 'string' && type.trim().length > 0
                    )
                )
            ) {
                return res.status(400).json({
                    success: false,
                    message: 'Disability types must be an array of valid text values.'
                });
            }

            const result = await AuthenticationService.registerLearner({
                name: name.trim(),
                email: email.trim().toLowerCase(),
                password,
                teacher_id: Number(teacher_id),
                disability_types: disability_types || []
            });

            return res.status(201).json({
                success: true,
                message: 'Learner registered successfully.',
                data: result
            });

        } catch (error) {
            return res.status(400).json({
                success: false,
                message: error.message
            });
        }
    }

    // ==========================================
    // USER LOGIN
    // ==========================================

    async login(req, res) {
        try {
            const { email, password } = req.body;

            if (!email || !password) {
                return res.status(400).json({
                    success: false,
                    message: 'Email and password are required.'
                });
            }

            const result = await AuthenticationService.login(
                email.trim().toLowerCase(),
                password
            );

            return res.status(200).json({
                success: true,
                message: 'Login successful.',
                data: result
            });

        } catch (error) {
            return res.status(401).json({
                success: false,
                message: error.message
            });
        }
    }

    // ==========================================
    // GET REGISTERED TEACHERS
    // ==========================================

    async getTeachers(req, res) {
        try {
            const teachers = await AuthenticationService.getTeachers();

            return res.status(200).json({
                success: true,
                data: teachers
            });

        } catch (error) {
            return res.status(500).json({
                success: false,
                message: 'Unable to retrieve teachers.'
            });
        }
    }
}

module.exports = new AuthenticationController();
