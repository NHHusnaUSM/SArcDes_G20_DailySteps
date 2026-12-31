require('dotenv').config()
const express = require('express')
const cors = require('cors')
const activityRouter = require('./routes/activity/activity.routes')
const authRouter = require('./routes/authentication/auth.routes')
const performanceRouter = require('./routes/performance/performance.routes')

const app = express()
const PORT = Number(process.env.PORT || 3000)

app.use(cors())
app.use(express.json())
app.get('/health', (req, res) => res.json({ status: 'ok' }))

app.use('/activity', activityRouter)
app.use('/auth', authRouter)
app.use('/performance', performanceRouter)

app.use((req, res) => {
  res.status(404).json({ error: { code: 'NOT_FOUND', message: 'Route not found.' } })
})

app.use((err, req, res, next) => {
  if (res.headersSent) return next(err)
  if (err.type === 'entity.parse.failed') {
    return res.status(400).json({ error: { code: 'INVALID_JSON', message: 'Invalid JSON body.' } })
  }
  if (err.type === 'entity.too.large') {
    return res.status(413).json({ error: { code: 'BODY_TOO_LARGE', message: 'Request too large.' } })
  }
  res.status(500).json({ error: { code: 'INTERNAL_ERROR', message: 'Unexpected server error.' } })
})

if (require.main === module) {
  app.listen(PORT, '127.0.0.1', () => {
    console.log(`DailySteps backend running on http://127.0.0.1:${PORT}`)
  })
}

module.exports = app
