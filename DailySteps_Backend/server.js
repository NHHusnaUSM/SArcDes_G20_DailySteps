require('dotenv').config();

const app = require('./src/app');
const { testConnection } = require('./src/Shared/Config/database');

// Server configuration
const PORT = process.env.PORT || 3000;

// Start server
const startServer = async () => {
    await testConnection();

    app.listen(PORT, () => {
        console.log('====================================');
        console.log('       DAILY STEPS BACKEND');
        console.log('====================================');
        console.log(`Server running at: http://localhost:${PORT}`);
        console.log(`Health check: http://localhost:${PORT}/api/health`);
        console.log('====================================');
    });
};

startServer();