require('dotenv').config();

const express = require('express');
const cors = require('cors');
const authRouter = require('./routes/authentication/auth.routes');

const app = express();
const port = Number(process.env.PORT || 3000);

app.use(cors());
app.use(express.json());

app.get('/health', (req, res) => {
  res.json({ status: 'ok' });
});

app.use('/api/auth', authRouter);

app.listen(port, '127.0.0.1', () => {
  console.log(`DailySteps API running at http://127.0.0.1:${port}`);
});