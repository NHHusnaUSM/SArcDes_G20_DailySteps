const { test } = require('node:test')
const assert = require('node:assert/strict')
const { createActivityService } = require('../activity/service')
const { createActivityRepository } = require('../activity/repository')
const content = require('../activity/content.json')

const brush = content.find(activity => activity.id === 'brush-teeth')

test('blank or missing files leave usable labels and narration', async () => {
  const activity = structuredClone(brush)
  const object = activity.objects[0]
  const step = activity.steps[0]
  object.imageSrc = ''
  delete object.audioSrc
  delete step.imageSrc
  step.audioSrc = '   '
  const service = createActivityService(createActivityRepository([activity]))
  const [card] = await service.getObjects(activity.id)
  assert.deepEqual(card.image, { alt: object.alt, src: null })
  assert.deepEqual(card.audio, { text: object.narration, src: null })
  const { steps } = await service.getTutorial(activity.id)
  assert.deepEqual(steps[0].image, { alt: step.alt, src: null })
  assert.deepEqual(steps[0].audio, { text: step.instruction, src: null })
})

test('a local asset reference follows the picture through shuffling', async () => {
  const activity = structuredClone(brush)
  const step = activity.steps[0]
  const base = `/media/activities/${activity.id}/${step.id}`
  step.imageSrc = base + '.webp'
  step.audioSrc = base + '.mp3'
  const service = createActivityService(createActivityRepository([activity]))
  const { steps } = await service.getTutorial(activity.id)
  assert.equal(steps[0].audio.src, step.audioSrc)
  const { pictures } = await service.getQuiz(activity.id)
  assert.equal(pictures.find(p => p.id === step.id).image.src, step.imageSrc)
})

test('invalid content fails during authoring instead of reaching the learner', () => {
  function reject(change, message) {
    const activity = structuredClone(brush)
    change(activity)
    assert.throws(() => createActivityRepository([activity]), message)
  }
  reject(a => { a.periods = ['later'] }, /periods/)
  reject(a => { a.objects = [] }, /object/)
  reject(a => { a.objects[0].narration = ' ' }, /narration/)
  reject(a => { a.steps[0].alt = '' }, /alt/)
  reject(a => { a.steps.pop() }, /five steps/)
  reject(a => { a.steps[0].id = a.steps[1].id }, /duplicate item/)
  reject(a => { a.steps[0].id = 'step-1' }, /opaque/)
  reject(a => { a.steps[0].imageSrc = '/step-1.png' }, /imageSrc/)
  assert.throws(() => createActivityRepository([brush, brush]), /duplicate activity/)
})

test('an incomplete sequence from an asynchronous adapter is rejected before shuffling', async () => {
  const service = createActivityService({
    async findById() { return { ...brush, steps: [] } },
  })
  await assert.rejects(service.getQuiz(brush.id), /five distinct pictures/)
})

function attemptFor(activity) {
  return {
    activityId: activity.id,
    period: activity.periods[0],
    quizId: activity.quizId,
    pictureIds: activity.steps.map(step => step.id),
  }
}

test('a dummy Performance handler receives position checks for each try, without a score or key', async () => {
  const service = createActivityService()
  const received = []
  async function dummyPerformance(submission) {
    received.push(await service.validateAttempt(submission))
  }

  for (const activity of content) {
    const attempt = attemptFor(activity)
    const [a, b, ...rest] = attempt.pictureIds
    const swapped = { ...attempt, pictureIds: [b, a, ...rest] }
    await dummyPerformance({ ...swapped, stars: 5, correctByPosition: [] })
    await dummyPerformance(attempt)
    assert.deepEqual(received.shift(), { ...swapped, correctByPosition: [false, false, true, true, true] })
    assert.deepEqual(received.shift(), { ...attempt, correctByPosition: [true, true, true, true, true] })
  }
})

test('invalid quiz, period, duplicate, missing, extra and foreign pictures cannot be submitted', async () => {
  const service = createActivityService()
  const attempt = attemptFor(brush)
  const ids = attempt.pictureIds
  const foreign = content.find(a => a.id === 'wash-hands').steps[0].id
  for (const change of [
    { quizId: 'different-quiz' },
    { period: 'unknown' },
    { pictureIds: null },
    { pictureIds: [ids[1], ...ids.slice(1)] },
    { pictureIds: ids.slice(1) },
    { pictureIds: [...ids, foreign] },
    { pictureIds: [foreign, ...ids.slice(1)] },
  ]) {
    await assert.rejects(service.validateAttempt({ ...attempt, ...change }), { status: 400 })
  }
})
