
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');

const AuthenticationModel = require('../Models/AuthenticationModel');

class AuthenticationService {

    // ==========================================
    // TEACHER REGISTRATION
    // ==========================================

    async registerTeacher(userData) {
        const { name, email, password } = userData;

        const existingUser = await AuthenticationModel.findUserByEmail(email);

        if (existingUser) {
            throw new Error('Email is already registered.');
        }

        const hashedPassword = await bcrypt.hash(password, 12);

        const userId = await AuthenticationModel.createUser(
            name,
            email,
            hashedPassword,
            'teacher'
        );

        return {
            user_id: userId,
            name,
            email,
            role: 'teacher'
        };
    }

    // ==========================================
    // LEARNER REGISTRATION
    // ==========================================

    async registerLearner(userData) {
        const {
            name,
            email,
            password,
            teacher_id,
            disability_types
        } = userData;

        const existingUser = await AuthenticationModel.findUserByEmail(email);

        if (existingUser) {
            throw new Error('Email is already registered.');
        }

        if (!teacher_id) {
            throw new Error('Please select a teacher.');
        }

        const teacher = await AuthenticationModel.findUserById(teacher_id);

        if (!teacher || teacher.role !== 'teacher') {
            throw new Error('Selected teacher does not exist.');
        }

        const hashedPassword = await bcrypt.hash(password, 12);

        const userId =
            await AuthenticationModel.createLearnerWithAssignmentAndDisabilities(
                name,
                email,
                hashedPassword,
                teacher_id,
                disability_types || []
            );

        return {
            user_id: userId,
            name,
            email,
            role: 'learner',
            teacher_id,
            disability_types: disability_types || []
        };
    }

    // ==========================================
    // USER LOGIN
    // ==========================================

    async login(email, password) {
        const user = await AuthenticationModel.findUserByEmail(email);

        if (!user) {
            throw new Error('Invalid email or password.');
        }

        const isPasswordValid = await bcrypt.compare(
            password,
            user.password
        );

        if (!isPasswordValid) {
            throw new Error('Invalid email or password.');
        }

        const token = jwt.sign(
            {
                user_id: user.user_id,
                role: user.role
            },
            process.env.JWT_SECRET,
            {
                expiresIn: '1d'
            }
        );

        const { password: storedPassword, ...userData } = user;

        return {
            user: userData,
            token
        };
    }

    // ==========================================
    // GET REGISTERED TEACHERS
    // ==========================================

    async getTeachers() {
        return await AuthenticationModel.getTeachers();
    }
}

module.exports = new AuthenticationService();
