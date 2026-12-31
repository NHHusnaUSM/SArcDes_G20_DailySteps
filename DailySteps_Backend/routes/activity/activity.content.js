const periods = [
  { id: 'morning', title: 'Morning' },
  { id: 'afternoon', title: 'Afternoon' },
  { id: 'evening', title: 'Evening' },
  { id: 'night', title: 'Night' },
]

function isSlug(value) {
  return typeof value === 'string' && /^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(value)
}

function isPeriod(value) {
  return periods.some(period => period.id === value)
}

function requireText(item, fields, location) {
  for (const field of fields) {
    if (typeof item[field] !== 'string' || !item[field].trim()) {
      throw new Error(`${location} needs a non-empty ${field}`)
    }
  }
}

// Keep step numbers out of filenames.
function checkMedia(item, activityId) {
  const base = `/media/activities/${activityId}/${item.id}`
  for (const [field, extensions] of Object.entries({
    imageSrc: ['webp', 'png', 'jpg'],
    audioSrc: ['mp3', 'ogg', 'wav'],
  })) {
    const src = item[field]
    if (src == null || (typeof src === 'string' && !src.trim())) continue
    if (!extensions.some(ext => src === `${base}.${ext}`)) {
      throw new Error(`Invalid ${field} for ${activityId}/${item.id}`)
    }
  }
}

function checkContent(activities) {
  const ids = new Set()
  const quizIds = new Set()

  for (const activity of activities) {
    const { id, quizId, periods, objects, steps } = activity
    if (!isSlug(id) || ids.has(id) || !isSlug(quizId) || quizIds.has(quizId)) {
      throw new Error(`Invalid or duplicate activity or quiz ID for ${id}`)
    }
    ids.add(id)
    quizIds.add(quizId)
    requireText(activity, ['title'], id)
    if (!Array.isArray(periods) || !periods.length || !periods.every(isPeriod)
        || new Set(periods).size !== periods.length) {
      throw new Error(`Invalid periods for ${id}`)
    }
    if (!Array.isArray(objects) || !objects.length || !Array.isArray(steps) || steps.length !== 5) {
      throw new Error(`${id} needs at least one object and exactly five steps`)
    }

    const itemIds = new Set()
    for (const item of [...objects, ...steps]) {
      if (!isSlug(item.id) || itemIds.has(item.id)) {
        throw new Error(`Invalid or duplicate item ID for ${id}`)
      }
      itemIds.add(item.id)
      checkMedia(item, id)
    }
    for (const object of objects) {
      requireText(object, ['name', 'purpose', 'alt', 'narration'], `${id}/${object.id}`)
    }
    for (const step of steps) {
      if (!/^[a-f][a-f0-9]{5}$/.test(step.id)) {
        throw new Error(`Use an opaque six-character picture ID for ${id}/${step.id}`)
      }
      requireText(step, ['instruction', 'alt'], `${id}/${step.id}`)
    }
  }
}

// Only tests use the in-memory catalogue. Requests use activity.db.js.
function createActivityRepository(activities) {
  checkContent(activities)
  return {
    listPeriods() {
      return periods
    },
    list(period) {
      return activities.filter(activity => period === undefined || activity.periods.includes(period))
    },
    findById(id) {
      const activity = activities.find(activity => activity.id === id)
      return activity && { quizType: 'sequence', prompt: 'Tap the pictures in order.', ...activity }
    },
  }
}

module.exports = { createActivityRepository, isPeriod, isSlug }
