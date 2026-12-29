const { test } = require('node:test')
const assert = require('node:assert/strict')
const db = require('../../config/db')
const activityDb = require('./activity.db')
const { createActivityService } = require('./activity.service')

test('Menu groups a reused activity once and keeps both periods when filtered', async t => {
  const shared = { id: 'pack-bag', title: 'Pack a Bag' }
  t.mock.method(db, 'execute', async () => [[
    { ...shared, period: 'morning' },
    { id: 'water-plants', title: 'Water Plants', period: 'evening' },
    { ...shared, period: 'night' },
  ]])
  assert.equal((await activityDb.list()).length, 2)
  assert.deepEqual(await activityDb.list('night'), [{ ...shared, periods: ['morning', 'night'] }])
})

test('Database lookup binds the slug and preserves the internal BIGINT key and quiz metadata', async t => {
  const activityKey = '9007199254740993'
  const activity = {
    activityKey, id: 'brush-teeth', title: 'Brush Teeth', period: 'morning',
    quizId: 'brush-teeth-sequence', quizType: 'sequence', prompt: 'Order these pictures.',
  }
  t.mock.method(db, 'execute', async (sql, args) => {
    if (sql.includes('FROM ACTIVITIES')) {
      assert.match(sql, /a\.slug = \?/)
      assert.deepEqual(args, [activity.id])
      return [[activity]]
    }
    assert.deepEqual(args, [activityKey])
    if (sql.includes('FROM ACTIVITY_OBJECTS')) {
      assert.match(sql, /ORDER BY display_order/)
      return [[{ id: 'toothbrush' }]]
    }
    assert.match(sql, /FROM ACTIVITY_STEPS .*ORDER BY step_order/)
    return [['dc710b', 'a841cf', 'f935aa', 'b69d01', 'e21b8f'].map(id => ({ id, alt: id }))]
  })
  const quiz = await createActivityService().getQuiz(activity.id)
  assert.equal(quiz.prompt, activity.prompt)
  assert.equal(quiz.quizId, activity.quizId)
  assert.equal(quiz.activityId, activity.id)
  assert.equal(quiz.pictures.length, 5)
  assert.ok(!('activityKey' in quiz))
})

test('Unknown slug stops before querying objects or steps', async t => {
  const execute = t.mock.method(db, 'execute', async () => [[]])
  await assert.rejects(createActivityService().getActivity('absent'), { status: 404 })
  assert.equal(execute.mock.callCount(), 1)
})
