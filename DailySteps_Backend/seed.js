require('dotenv').config()
const fs = require('node:fs')
const path = require('node:path')
const { createHash } = require('node:crypto')
const db = require('./config/db')
const routines = require('./routes/activity/routines.json')

// All scripts run on the configured schema, including when testing on another database.
async function script(connection, file) {
  const sql = fs.readFileSync(path.join(__dirname, file), 'utf8')
  for (const statement of sql.split(/;\s*(?:\r?\n|$)/)) {
    if (statement.trim()) await connection.query(statement)
  }
}

async function addObject(connection, routine, object, position) {
  const slug = 'routine-object-' + object.id
  const execute = (sql, values) => connection.execute(sql, values)
  await execute(`INSERT INTO ACTIVITIES (slug,title) VALUES (?,?)
    ON DUPLICATE KEY UPDATE id=id`, [slug, object.name])
  const [[{ id }]] = await execute('SELECT CAST(id AS CHAR) AS id FROM ACTIVITIES WHERE slug=?', [slug])

  await execute(`INSERT INTO ROUTINE_ACTIVITIES (object_id,routine_id,activity_id,display_order)
    VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE object_id=object_id`, [object.id, routine.id, id, position])
  const [mapping] = await execute(`SELECT object_id FROM ROUTINE_ACTIVITIES
    WHERE object_id=? AND routine_id=? AND activity_id=? AND display_order=?`, [object.id,routine.id,id,position])
  if (!mapping.length) throw new Error('Existing routine mapping conflicts with ' + slug)

  await execute(`INSERT INTO ACTIVITY_PERIODS (activity_id,period_id) VALUES (?,?)
    ON DUPLICATE KEY UPDATE activity_id=activity_id`, [id,routine.period])
  await execute(`INSERT INTO ACTIVITY_OBJECTS
    (activity_id,object_id,display_order,name,purpose,alt_text,narration,image_src,audio_src)
    VALUES (?,?,1,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE object_id=object_id`,
    [id, String(object.id), object.name, object.description, object.name, object.description, object.animation, object.audio])
  await execute(`INSERT INTO QUIZZES (id,activity_id,quiz_type,prompt)
    VALUES (?,?,'guided','Tap the pictures in order.') ON DUPLICATE KEY UPDATE id=id`, [slug+'-guided',id])
  const [quiz] = await execute("SELECT id FROM QUIZZES WHERE id=? AND activity_id=? AND quiz_type='guided'",[slug+'-guided',id])
  if (!quiz.length) throw new Error('Existing quiz conflicts with ' + slug)

  for (const [i, step] of object.steps.entries()) {
    const key = createHash('sha256').update(slug + '/' + (i+1)).digest('hex').slice(0,6)
    await execute(`INSERT INTO ACTIVITY_STEPS
      (activity_id,step_id,step_order,instruction,alt_text,image_src,audio_src)
      VALUES (?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE step_id=step_id`,
      [id,key,i+1,step.instruction,step.instruction,step.animation,step.audio])
  }
}

async function seed() {
  const connection = await db.getConnection()
  try {
    await script(connection, 'integration.sql')
    await script(connection, 'routes/performance/attempts.sql')
    await script(connection, 'routes/activity/activity.sql')
    await connection.beginTransaction()
    for (const routine of routines) {
      await connection.execute(`INSERT INTO ROUTINES (id,period_id,name,description,animation,audio)
        VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE id=id`,
        [routine.id,routine.period,routine.name,routine.description,routine.animation,routine.audio])
      for (const [index, object] of routine.objects.entries()) {
        await addObject(connection, routine, object, index + 1)
      }
    }
    await connection.commit()
    const [[summary]] = await connection.query(`SELECT COUNT(DISTINCT ra.routine_id) AS routines,
      COUNT(DISTINCT ra.object_id) AS objects, COUNT(*) AS steps
      FROM ROUTINE_ACTIVITIES ra JOIN ACTIVITY_STEPS s ON s.activity_id=ra.activity_id`)
    console.log('Guided catalogue:', summary)
  } catch (error) {
    await connection.rollback()
    throw error
  } finally {
    connection.release()
  }
}

seed().catch(error => {
  console.error('Seed failed:', error.code || error.message, 'Check DB settings and import dailystep.sql first.')
  process.exitCode = 1
}).finally(() => db.end())
