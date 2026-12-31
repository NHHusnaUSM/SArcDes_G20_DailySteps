const { test } = require('node:test')
const assert = require('node:assert/strict')
const { evaluateTaps } = require('./assessment')
const { ActivityError } = require('./activity.service')
const routines = require('./routines.json')

const brush = {
  routineId: 1, period: 'morning', quizId: 'test-101',
  steps: ['ffffff', '000000', 'abcdef'].map(id => ({ id }))
}
const [one, two, three] = brush.steps.map(s => s.id)
const submit = (taps, routineId = 1) => evaluateTaps(brush, { routineId, taps })

test('Repeated mistakes on one step deduct first-try credit only once', () => {
  const result = submit([two, three, two, one, two, three])
  assert.deepEqual(result.mistakesByStep, [3, 0, 0])
  assert.equal(result.correctCount, 2)
  assert.equal(result.score, 67)
  assert.equal(submit([one, two, three]).score, 100)
})

test('Reject mismatched routines, incomplete answers, foreign pictures and taps after completion', () => {
  for (const taps of [[], [one, two], ['123456', one, two, three], [one, two, three, three]]) {
    assert.throws(() => submit(taps), ActivityError)
  }
  assert.throws(() => submit([one, two, three], 8), ActivityError)
})

test('The catalogue has unique IDs and an image and narration for every lesson', () => {
  const objects = routines.flatMap(r => r.objects)
  const steps = objects.flatMap(o => o.steps)
  assert.equal(new Set(routines.map(r => r.id)).size, routines.length)
  assert.equal(new Set(objects.map(o => o.id)).size, objects.length)
  for (const object of objects) assert.ok([3, 4].includes(object.steps.length))
  for (const item of [...routines, ...objects, ...steps]) {
    assert.match(item.animation, /^assets\/lottie\/.+\.(json|lottie)$/)
    assert.match(item.audio, /^assets\/audio\/.+\.mp3$/)
  }
})
