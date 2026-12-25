const express = require('express');
const performanceRoutes = require('./routes/performance');

const app = express();

app.use(express.json());

app.use('/api/performance', performanceRoutes);

app.listen(3001, '127.0.0.1', () => {
    console.log('Performance server running on port 3001');
});