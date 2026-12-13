const { before, after, test } = require('node:test')
const assert = require('node:assert/strict')
const { once } = require('node:events')
const express = require('express')
const { createActivityRouter } = require('../routes/activity')
const { createActivityRepository } = require('../activity/repository')
const { createActivityService } = require('../activity/service')
const content = require('../activity/content.json')

let server
let baseUrl

async function startServer(service) {
  const app = express()
  app.use('/api', createActivityRouter(service))
  const listener = app.listen(0, '127.0.0.1')
  await once(listener, 'listening')
  return listener
}

before(async () => {
  server = await startServer()
  baseUrl = `http://127.0.0.1:${server.address().port}/api`
})

after(() => server?.close())

async function get(path, status = 200) {
  const response = await fetch(baseUrl + path)
  assert.equal(response.status, status, path)
  assert.match(response.headers.get('content-type'), /^application\/json/)
  const body = await response.json()
  if (status === 200) {
    assert.deepEqual(Object.keys(body), ['data'])
    return body.data
  }
  assert.deepEqual(Object.keys(body), ['error'])
  assert.match(body.error.code, /\S/)
  assert.match(body.error.message, /\S/)
}

function checkMedia({ image, audio }) {
  assert.match(image.alt, /\S/)
  assert.match(audio.text, /\S/)
  if (image.src !== null) assert.match(image.src, /^\/media\/activities\//)
  if (audio.src !== null) assert.match(audio.src, /^\/media\/activities\//)
}

const examples = [
  ['morning', 'brush-teeth', 'Brush Teeth'],
  ['afternoon', 'wash-hands', 'Wash Hands'],
  ['evening', 'water-plants', 'Water Plants'],
  ['night', 'prepare-for-bed', 'Prepare for Bed'],
]

test('periods follow the daily routine and filtering returns only matching activities', async () => {
  const periods = await get('/periods')
  assert.deepEqual(periods.map(p => p.id), examples.map(([period]) => period))
  assert.deepEqual(periods.map(p => p.title), ['Morning', 'Afternoon', 'Evening', 'Night'])
  const all = await get('/activities')
  for (const [period, id] of examples) {
    const filtered = await get(`/activities?period=${period}`)
    assert.deepEqual(filtered, all.filter(activity => activity.periods.includes(period)))
    assert.ok(filtered.some(activity => activity.id === id))
  }
})

for (const [period, id, title] of examples) {
  test(`${title} links recognition and guided steps to a shuffled five-picture quiz`, async () => {
    const path = `/activities/${id}`
    const activity = await get(path)
    assert.equal(activity.id, id)
    assert.equal(activity.title, title)
    assert.ok(activity.periods.includes(period))

    const objects = await get(path + '/objects')
    assert.ok(objects.length > 0)
    assert.equal(objects.length, activity.objectCount)
    for (const object of objects) {
      assert.match(object.name, /\S/)
      checkMedia(object)
    }

    const tutorial = await get(path + '/tutorial')
    assert.equal(tutorial.activityId, id)
    assert.deepEqual(tutorial.functions.map(f => f.objectId), objects.map(object => object.id))
    for (const entry of tutorial.functions) assert.match(entry.purpose, /\S/)
    assert.equal(activity.stepCount, 5)
    assert.deepEqual(tutorial.steps.map(step => step.order), [1, 2, 3, 4, 5])
    for (const step of tutorial.steps) {
      assert.match(step.id, /^[a-f][a-f0-9]{5}$/)
      assert.match(step.instruction, /\S/)
      checkMedia(step)
    }

    const quiz = await get(path + '/quiz')
    assert.deepEqual(Object.keys(quiz).sort(), ['activityId', 'pictures', 'prompt', 'quizId', 'type'])
    assert.equal(quiz.activityId, id)
    assert.match(quiz.quizId, /\S/)
    assert.equal(quiz.quizId, activity.quizId)
    assert.equal(quiz.type, 'sequence')
    assert.match(quiz.prompt, /\S/)
    const pictures = tutorial.steps.map(({ id, image }) => ({
      id,
      image: { alt: image.alt, src: image.src },
    }))
    assert.equal(quiz.pictures.length, 5)
    assert.notDeepEqual(quiz.pictures, pictures)
    assert.deepEqual(new Set(quiz.pictures), new Set(pictures))
    assert.deepEqual(await get(path + '/tutorial'), tutorial)
  })
}

test('invalid filters and malformed IDs return JSON errors', async () => {
  for (const filter of ['', 'midnight', 'morning&period=night']) {
    await get('/activities?period=' + filter, 400)
  }
  await get('/activities/brush%20teeth', 400)
  await get('/activities/%ZZ', 400)
})

test('unknown activities return a JSON 404 on every lookup route', async () => {
  for (const suffix of ['', '/objects', '/tutorial', '/quiz']) {
    await get('/activities/no-such-activity' + suffix, 404)
  }
})

test('a fifth activity works in two periods through the same router and service', async t => {
  // Test content only. The four-activity catalogue stays unchanged.
  const extra = {
    id: 'pack-bag', title: 'Pack a Bag', periods: ['morning', 'night'], quizId: 'pack-bag-sequence',
    objects: [{
      id: 'bag', name: 'Bag', purpose: 'A bag holds your books.',
      alt: 'A red school bag.', narration: 'This is a bag.',
    }],
    steps: [
      { id: 'fb8013', instruction: 'Pick up the bag.', alt: 'A child lifts the bag.' },
      { id: 'bd3ee7', instruction: 'Open the bag.', alt: 'A hand opens the zip.' },
      { id: 'a403cb', instruction: 'Put a book inside.', alt: 'A book slides into the bag.' },
      { id: 'cc122a', instruction: 'Zip up the bag.', alt: 'A hand closes the zip.' },
      { id: 'e934b1', instruction: 'Put the bag by the door.', alt: 'The bag sits by the door.' },
    ],
  }
  const repository = createActivityRepository([...content, extra])
  const service = createActivityService(repository)
  const preview = await startServer(service)
  t.after(() => preview.close())
  const endpoint = `http://127.0.0.1:${preview.address().port}/api/activities`
  async function read(suffix) {
    const res = await fetch(endpoint + suffix)
    assert.equal(res.status, 200)
    return (await res.json()).data
  }
  assert.equal((await read('')).length, content.length + 1)
  for (const period of extra.periods) {
    const activities = await read('?period=' + period)
    assert.equal(activities.filter(a => a.id === extra.id).length, 1)
  }
  assert.equal((await read('/pack-bag/objects'))[0].name, 'Bag')
  const tutorial = await read('/pack-bag/tutorial')
  const quiz = await read('/pack-bag/quiz')
  assert.equal(quiz.pictures.length, 5)
  const result = await service.validateAttempt({
    period: 'night', activityId: extra.id, quizId: quiz.quizId,
    pictureIds: tutorial.steps.map(step => step.id),
  })
  assert.ok(result.correctByPosition.every(Boolean))
  await get('/activities/pack-bag', 404)
})
