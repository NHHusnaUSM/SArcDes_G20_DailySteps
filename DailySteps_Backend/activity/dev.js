// Local read-only preview while the shared server and login are under development.
const express = require('express')
const { createActivityRouter } = require('../routes/activity')

const app = express()
app.use('/api', createActivityRouter())
app.use((req, res) => {
  res.status(404).json({ error: { code: 'NOT_FOUND', message: 'Route not found.' } })
})

app.listen(3000, '127.0.0.1', () => {
  console.log('Activity preview (no login) at http://127.0.0.1:3000/api/periods')
})
