const db = require('../../config/db')

async function listPeriods() {
  const [rows] = await db.execute('SELECT id, title FROM PERIODS ORDER BY display_order')
  return rows
}

// Keep every period on a matching activity, even when the menu is filtered.
async function list(period) {
  const [rows] = await db.execute(
    `SELECT a.slug AS id, a.title, p.id AS period
     FROM ACTIVITIES AS a
     JOIN ACTIVITY_PERIODS AS ap ON ap.activity_id = a.id
     JOIN PERIODS AS p ON p.id = ap.period_id
     JOIN QUIZZES AS q ON q.activity_id = a.id AND q.quiz_type = 'sequence'
     ORDER BY p.display_order, a.id`
  )
  const activities = new Map()
  for (const row of rows) {
    if (!activities.has(row.id)) {
      activities.set(row.id, { id: row.id, title: row.title, periods: [] })
    }
    activities.get(row.id).periods.push(row.period)
  }
  return [...activities.values()].filter(a => period === undefined || a.periods.includes(period))
}

async function findById(slug) {
  const [rows] = await db.execute(
    `SELECT CAST(a.id AS CHAR) AS activityKey, a.slug AS id, a.title, p.id AS period,
            q.id AS quizId, q.quiz_type AS quizType, q.prompt
     FROM ACTIVITIES AS a
     JOIN ACTIVITY_PERIODS AS ap ON ap.activity_id = a.id
     JOIN PERIODS AS p ON p.id = ap.period_id
     JOIN QUIZZES AS q ON q.activity_id = a.id
     WHERE a.slug = ? AND q.quiz_type = 'sequence'
     ORDER BY p.display_order`,
    [slug]
  )
  if (!rows.length) return null
  // The numeric FK stays internal. The client continues to use the public slug.
  const { activityKey, id, title, quizId, quizType, prompt } = rows[0]
  const [[objects], [steps]] = await Promise.all([
    db.execute(
      `SELECT object_id AS id, name, purpose, alt_text AS alt, narration,
              image_src AS imageSrc, audio_src AS audioSrc
       FROM ACTIVITY_OBJECTS WHERE activity_id = ? ORDER BY display_order`,
      [activityKey]
    ),
    db.execute(
      `SELECT step_id AS id, instruction, alt_text AS alt,
              image_src AS imageSrc, audio_src AS audioSrc
       FROM ACTIVITY_STEPS WHERE activity_id = ? ORDER BY step_order`,
      [activityKey]
    ),
  ])
  return { id, title, periods: rows.map(row => row.period), quizId, quizType, prompt, objects, steps }
}

module.exports = { listPeriods, list, findById }
