const express = require('express');
const authRouter = require('./routes/authnetication');

const app = express();

app.use(express.json());
app.use('/api/auth', authRouter);

app.listen(3000, '127.0.0.1', () => {
  console.log('DailySteps API running at http://127.0.0.1:3000');
});