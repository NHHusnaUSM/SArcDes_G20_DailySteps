const { before, after, test, mock } = require('node:test')
const assert = require('node:assert/strict')
const { once } = require('node:events')
const { createHash } = require('node:crypto')
const app = require('../../server')
const db = require('../../config/db')
const activityDb = require('./activity.db')
const { createActivityRepository } = require('./activity.content')
const { createActivityService } = require('./activity.service')
const content = require('./content.json')

const learnerToken = 'a'.repeat(64)
const teacherToken = 'b'.repeat(64)
const headers = { Authorization: 'Bearer ' + learnerToken }
const hash = token => createHash('sha256').update(token).digest()
let server
let origin
let baseUrl

function useCatalogue(mocks, repository) {
  for (const method of ['listPeriods', 'list', 'findById']) {
    mocks.method(activityDb, method, repository[method])
  }
}

before(async () => {
  // Run the real router, service and role guard without a local database.
  useCatalogue(mock, createActivityRepository(content))
  mock.method(db, 'execute', async (sql, [tokenHash]) => {
    assert.match(sql, /AUTH_SESSIONS/)
    if (tokenHash.equals(hash(learnerToken))) return [[{ user_id: 'test-1', role: 'learner' }]]
    if (tokenHash.equals(hash(teacherToken))) return [[{ user_id: 'test-2', role: 'teacher' }]]
    return [[]]
  })
  server = app.listen(0, '127.0.0.1')
  await once(server, 'listening')
  origin = `http://127.0.0.1:${server.address().port}`
  baseUrl = origin + '/activity'
})

after(() => {
  mock.restoreAll()
  server?.close()
})

test('Public health check and JSON errors on the shared server', async () => {
  const health = await fetch(origin + '/health')
  assert.equal(health.status, 200)
  assert.deepEqual(await health.json(), { status: 'ok' })
  const missing = await fetch(origin + '/unregistered')
  assert.equal(missing.status, 404)
  assert.equal((await missing.json()).error.code, 'NOT_FOUND')
  const invalid = await fetch(baseUrl + '/activities', {
    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: '{',
  })
  assert.equal(invalid.status, 400)
  assert.equal((await invalid.json()).error.code, 'INVALID_JSON')
})

test('All six endpoints require a learner session', async () => {
  const item = '/activities/brush-teeth'
  const paths = ['/periods', '/activities', item, item + '/objects', item + '/tutorial', item + '/quiz']
  for (const path of paths) {
    for (const [token, status, code] of [
      ['', 401, 'UNAUTHORIZED'],
      ['malformed', 401, 'UNAUTHORIZED'],
      ['c'.repeat(64), 401, 'SESSION_EXPIRED'],
      [teacherToken, 403, 'FORBIDDEN'],
    ]) {
      const res = await fetch(baseUrl + path, { headers: token ? { Authorization: 'Bearer ' + token } : {} })
      assert.equal(res.status, status, path)
      const { error } = await res.json()
      assert.equal(error.code, code)
      assert.match(error.message, /\S/)
    }
  }
})

test('Database failures return safe errors and do not fall back to sample content', async t => {
  const unavailable = async () => { throw new Error('Private connection details') }
  t.mock.method(activityDb, 'listPeriods', unavailable)
  const response = await fetch(baseUrl + '/periods', { headers })
  assert.equal(response.status, 500)
  assert.deepEqual(await response.json(), {
    error: { code: 'ACTIVITY_ERROR', message: 'Unable to load activity content.' },
  })
  t.mock.method(db, 'execute', unavailable)
  const denied = await fetch(baseUrl + '/periods', { headers })
  assert.equal(denied.status, 500)
  assert.deepEqual(await denied.json(), {
    error: { code: 'INTERNAL_ERROR', message: 'Unable to check access right now.' },
  })
})

async function get(path, status = 200) {
  const response = await fetch(baseUrl + path, { headers })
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

test('List periods and filter activities', async () => {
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
  test(`${title} objects, tutorial and quiz`, async () => {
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

test('Invalid period or ID returns 400', async () => {
  for (const filter of ['', 'midnight', 'morning&period=night']) {
    await get('/activities?period=' + filter, 400)
  }
  await get('/activities/brush%20teeth', 400)
  await get('/activities/%ZZ', 400)
})

test('Unknown activity returns 404', async () => {
  for (const suffix of ['', '/objects', '/tutorial', '/quiz']) {
    await get('/activities/no-such-activity' + suffix, 404)
  }
})

test('Show a fifth activity in two periods', async t => {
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
  await get('/activities/pack-bag', 404)
  useCatalogue(t.mock, repository)
  const read = suffix => get('/activities' + suffix)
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
  t.mock.restoreAll()
  await get('/activities/pack-bag', 404)
})
