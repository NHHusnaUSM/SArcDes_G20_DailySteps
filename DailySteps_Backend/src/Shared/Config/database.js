
const mysql = require('mysql2/promise');

// ==========================================
// MYSQL DATABASE CONNECTION
// ==========================================

const pool = mysql.createPool({
    host: process.env.DB_HOST,
    port: Number(process.env.DB_PORT),
    user: process.env.DB_USER,
    password: process.env.DB_PASSWORD,
    database: process.env.DB_NAME,

    // MySQL Authentication
    enableKeepAlive: true,
    flags: ['+CONNECT_WITH_DB'],

    // Local development: allow RSA public key retrieval
    allowPublicKeyRetrieval: true,

    // Connection Pool Settings
    waitForConnections: true,
    connectionLimit: 10,
    queueLimit: 0
});

// ==========================================
// TEST DATABASE CONNECTION
// ==========================================

const testConnection = async () => {
    try {
        const connection = await pool.getConnection();

        console.log('MySQL database connected successfully!');

        connection.release();

    } catch (error) {
        console.error('MySQL connection failed:', error.message);
        process.exitCode = 1;
    }
};

// ==========================================
// EXPORT
// ==========================================

module.exports = {
    pool,
    testConnection
};
