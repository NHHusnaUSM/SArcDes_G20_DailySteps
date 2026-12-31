const db = require('../../config/db')
const { ActivityError } = require('./activity.service')
const { isPeriod } = require('./activity.content')

function numericId(value) {
  if (!/^[1-9]\d{0,9}$/.test(String(value)) || Number(value) > 4294967295) {
    throw new ActivityError(400, 'INVALID_ID', 'Choose a valid lesson.')
  }
  return Number(value)
}

const routineFields = 'id, period_id AS period, name, description, animation, audio'

async function listRoutines(period) {
  if (!isPeriod(period)) throw new ActivityError(400, 'INVALID_PERIOD', 'Choose a time of day.')
  const [rows] = await db.execute(
    `SELECT ${routineFields} FROM ROUTINES WHERE period_id=? ORDER BY id`, [period])
  return rows
}

async function getRoutine(value) {
  const id = numericId(value)
  const [[routine]] = await db.execute(`SELECT ${routineFields} FROM ROUTINES WHERE id=?`, [id])
  if (!routine) throw new ActivityError(404, 'ROUTINE_NOT_FOUND', 'Routine not found.')
  const [objects] = await db.execute(
    `SELECT ra.object_id AS id, o.name, o.purpose AS description,
            o.image_src AS animation, o.audio_src AS audio
     FROM ROUTINE_ACTIVITIES ra JOIN ACTIVITY_OBJECTS o ON o.activity_id=ra.activity_id
     WHERE ra.routine_id=? ORDER BY ra.display_order`, [id])
  return { ...routine, objects }
}

async function getObject(value) {
  const id = numericId(value)
  const [[row]] = await db.execute(
    `SELECT ra.routine_id AS routineId, CAST(ra.activity_id AS CHAR) AS activityKey, q.id AS quizId
     FROM ROUTINE_ACTIVITIES ra JOIN QUIZZES q ON q.activity_id=ra.activity_id
     WHERE ra.object_id=? AND q.quiz_type='guided'`, [id])
  if (!row) throw new ActivityError(404, 'OBJECT_NOT_FOUND', 'Object not found.')
  const routine = await getRoutine(row.routineId)
  const index = routine.objects.findIndex(item => item.id === id)
  const next = routine.objects[index+1]
  const [steps] = await db.execute(
    `SELECT step_id AS id, instruction, image_src AS animation, audio_src AS audio
     FROM ACTIVITY_STEPS WHERE activity_id=? ORDER BY step_order`, [row.activityKey])
  if (index < 0 || ![3,4].includes(steps.length)) throw new Error('Incomplete lesson')
  return {
    ...routine.objects[index], steps, quizId: row.quizId, period: routine.period,
    routineId: routine.id, routineName: routine.name,
    nextObjectId: next?.id ?? null, nextObjectName: next?.name ?? null
  }
}

module.exports = { listRoutines, getRoutine, getObject }
