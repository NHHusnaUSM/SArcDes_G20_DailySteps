require('dotenv').config()
const express = require('express')
const cors = require('cors')
const activityRouter = require('./routes/activity/activity.routes')

const app = express()
const PORT = process.env.PORT || 3000

app.use(cors())
app.use(express.json())
app.get('/health', (req, res) => res.json({ status: 'ok' }))

app.use('/activity', activityRouter)

app.use((req, res) => {
  res.status(404).json({ error: { code: 'NOT_FOUND', message: 'Route not found.' } })
})

app.use((err, req, res, next) => {
  if (res.headersSent) return next(err)
  if (err.type === 'entity.parse.failed') {
    return res.status(400).json({ error: { code: 'INVALID_JSON', message: 'Invalid JSON body.' } })
  }
  if (err.type === 'entity.too.large') {
    return res.status(413).json({ error: { code: 'BODY_TOO_LARGE', message: 'Request body too large.' } })
  }
  res.status(500).json({ error: { code: 'INTERNAL_ERROR', message: 'Unexpected server error.' } })
})

if (require.main === module) {
  app.listen(PORT, () => {
    console.log(`DailySteps backend running on http://localhost:${PORT}`)
  })
}

module.exports = app
