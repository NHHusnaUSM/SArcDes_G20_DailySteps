const express = require('express')
const cors = require('cors')

const { createActivityRouter } = require('./routes/activity')
const performanceRouter = require('./routes/performance')
// Check routes/authnetication.js's last line first:
// const authRouter = require('./routes/authnetication')

const app = express()
const PORT = process.env.PORT || 3000

app.use(cors())
app.use(express.json())

// Health check to verify the aggregator is running
app.get('/health', (req, res) => {
  res.json({ status: 'ok' })
})

// Backend module aggregator mounts
app.use('/api/activity', createActivityRouter())
app.use('/api/performance', performanceRouter)
// app.use('/api/auth', authRouter) // or createAuthRouter() if it exports a factory

// 404 handler for unknown routes
app.use((req, res) => {
  res.status(404).json({ error: { code: 'NOT_FOUND', message: 'Route not found.' } })
})

// Global fallback error handler
app.use((err, req, res, next) => {
  if (res.headersSent) return next(err)
  console.error(err)
  res.status(500).json({ error: { code: 'INTERNAL_ERROR', message: 'Unexpected server error.' } })
})

app.listen(PORT, () => {
  console.log(`DailySteps backend running on http://localhost:${PORT}`)
})