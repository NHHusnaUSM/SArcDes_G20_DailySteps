require('dotenv').config()
const express = require('express')
const cors = require('cors')
const activityRouter = require('./routes/activity/activity.routes')
const authRouter = require('./routes/authentication/auth.routes')
const performanceRouter = require('./routes/performance/performance.routes')
const app = express()
const PORT = process.env.PORT || 3000
app.use(cors())
app.use(express.json())
// Health check to verify the aggregator is running
app.get('/health', (req, res) => {
  res.json({ status: 'ok' })
})
// Mount feature modules (same router contract for all)
app.use('/activity', activityRouter)
app.use('/auth', authRouter)
app.use('/performance', performanceRouter)
// 404 fallback
app.use((req, res) => {
  res.status(404).json({
    error: { code: 'NOT_FOUND', message: 'Route not found.' }
  })
})
// Global error fallback
app.use((err, req, res, next) => {
  if (res.headersSent) return next(err)
  console.error(err)
  res.status(500).json({
    error: { code: 'INTERNAL_ERROR', message: 'Unexpected server error.' }
  })
})
app.listen(PORT, () => {
  console.log(`DailySteps backend running on http://localhost:${PORT}`)
})