
const express = require('express');

const app = express();

// ==========================================
// MODULE ROUTES
// ==========================================

const authenticationRoutes = require('./Modules/Authentication/Routes/authentication.routes');
const learningRoutes = require('./Modules/Learning/Routes/learning.routes');
const assessmentRoutes = require('./Modules/Assessment/Routes/assessment.routes');
const performanceRoutes = require('./Modules/Performance/Routes/performance.routes');

// ==========================================
// MIDDLEWARE
// ==========================================

app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

app.use('/api/auth', authenticationRoutes);

// ==========================================
// LEARNING ROUTES
// ==========================================

app.use('/api/learning', learningRoutes);

// ==========================================
// ASSESSMENT ROUTES
// ==========================================

app.use('/api/assessment', assessmentRoutes);

// ==========================================
// PERFORMANCE ROUTES
// ==========================================

app.use('/api/performance', performanceRoutes);

// ==========================================
// API HEALTH CHECK
// ==========================================

app.get('/', (req, res) => {
    res.status(200).json({
        success: true,
        message: 'Welcome to DailySteps Backend API',
        version: '1.0.0'
    });
});

app.get('/api/health', (req, res) => {
    res.status(200).json({
        success: true,
        message: 'DailySteps API is running'
    });
});

// ==========================================
// EXPORT APPLICATION
// ==========================================

module.exports = app;
