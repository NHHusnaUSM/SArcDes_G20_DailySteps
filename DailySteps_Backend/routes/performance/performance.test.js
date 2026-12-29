require('dotenv').config();

const express = require('express');
const performanceRouter = require('./performance.routes');

const app = express();

app.use(express.json());

app.get('/health', (req, res) => {
    res.json({ status: 'ok' });
});

app.use('/api/performance', performanceRouter);

// Handle unknown routes
app.use((req, res) => {
    res.status(404).json({
        error: {
            code: 'NOT_FOUND',
            message: 'Route not found.'
        }
    });
});

// Global error handler
app.use((err, req, res, next) => {
    if (res.headersSent) return next(err);

    console.error(err);

    res.status(500).json({
        error: {
            code: 'INTERNAL_ERROR',
            message: 'Unexpected server error.'
        }
    });
});

app.listen(3001, '127.0.0.1', () => {
    console.log('Performance test server running on port 3001');
});