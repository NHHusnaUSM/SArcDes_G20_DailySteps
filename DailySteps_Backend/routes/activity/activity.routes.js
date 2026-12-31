const express = require('express')
const requireRole = require('../../middleware/requireRole')
const { createActivityService, ActivityError } = require('./activity.service')

const routines = require('./routines')
const router = express.Router()
const service = createActivityService()
const learner = requireRole('learner')

function get(path, read) {
  router.get(path, learner, async (req, res) => {
    res.json({ data: await read(req) })
  })
}

get('/periods', () => service.listPeriods())
get('/routines', req => routines.listRoutines(req.query.period))
get('/routines/:id', req => routines.getRoutine(req.params.id))
get('/objects/:id', req => routines.getObject(req.params.id))
get('/activities', req => service.listActivities(req.query.period))
get('/activities/:activityId', req => service.getActivity(req.params.activityId))
get('/activities/:activityId/objects', req => service.getObjects(req.params.activityId))
get('/activities/:activityId/tutorial', req => service.getTutorial(req.params.activityId))
get('/activities/:activityId/quiz', req => service.getQuiz(req.params.activityId))

router.use((error, req, res, next) => {
  if (res.headersSent) return next(error)
  if (error instanceof ActivityError) {
    return res.status(error.status).json({ error: { code: error.code, message: error.message } })
  }
  if (error instanceof URIError && error.status === 400) {
    return res.status(400).json({ error: { code: 'INVALID_ACTIVITY_ID', message: 'Invalid URL encoding.' } })
  }
  res.status(500).json({ error: { code: 'ACTIVITY_ERROR', message: 'Unable to load activity content.' } })
})

module.exports = router
