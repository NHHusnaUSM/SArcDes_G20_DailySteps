const { randomInt } = require('node:crypto')
const { createActivityRepository, periods, isPeriod, isSlug } = require('./repository')

class ActivityError extends Error {
  constructor(status, code, message) {
    super(message)
    this.status = status
    this.code = code
  }
}

function summary({ id, title, periods }) {
  return { id, title, periods }
}

function image(item) {
  return { alt: item.alt, src: item.imageSrc?.trim() || null }
}

function audio(item, text) {
  return { text, src: item.audioSrc?.trim() || null }
}

function shuffledPictures(steps) {
  // Shuffle a public projection, never the ordered tutorial held by the repository.
  const pictures = steps.map(step => ({ id: step.id, image: image(step) }))
  do {
    for (let i = pictures.length - 1; i > 0; i--) {
      const j = randomInt(i + 1)
      const previous = pictures[i]
      pictures[i] = pictures[j]
      pictures[j] = previous
    }
  } while (pictures.every((picture, i) => picture.id === steps[i].id))
  return pictures
}

function createActivityService(repository = createActivityRepository()) {
  async function find(id) {
    if (!isSlug(id)) {
      throw new ActivityError(400, 'INVALID_ACTIVITY_ID', 'Use a valid activity ID.')
    }
    const activity = await repository.findById(id)
    if (!activity) {
      throw new ActivityError(404, 'ACTIVITY_NOT_FOUND', 'Activity not found.')
    }
    // An external store must also supply a complete, unambiguous sequence.
    if (activity.steps.length !== 5 || new Set(activity.steps.map(step => step.id)).size !== 5) {
      throw new Error('Expected five distinct pictures')
    }
    return activity
  }

  return {
    listPeriods() {
      return periods
    },

    async listActivities(period) {
      if (period !== undefined && !isPeriod(period)) {
        throw new ActivityError(400, 'INVALID_PERIOD', 'Choose morning, afternoon, evening or night.')
      }
      const activities = await repository.list(period)
      return activities.map(summary)
    },

    async getActivity(id) {
      const activity = await find(id)
      return {
        ...summary(activity),
        quizId: activity.quizId,
        objectCount: activity.objects.length,
        stepCount: activity.steps.length,
      }
    },

    async getObjects(id) {
      const { objects } = await find(id)
      return objects.map(object => ({
        id: object.id,
        name: object.name,
        image: image(object),
        audio: audio(object, object.narration),
      }))
    },

    async getTutorial(id) {
      const { objects, steps } = await find(id)
      return {
        activityId: id,
        functions: objects.map(object => ({ objectId: object.id, purpose: object.purpose })),
        steps: steps.map((step, index) => ({
          id: step.id,
          order: index + 1,
          instruction: step.instruction,
          image: image(step),
          audio: audio(step, step.instruction),
        })),
      }
    },

    async getQuiz(id) {
      const { quizId, steps } = await find(id)
      return {
        activityId: id,
        quizId,
        type: 'sequence',
        prompt: 'Tap the pictures in order.',
        pictures: shuffledPictures(steps),
      }
    },

    // Server-only handoff. Performance decides how to score and store each attempt.
    async validateAttempt(attempt) {
      const { activityId, quizId, period, pictureIds } = attempt ?? {}
      const activity = await find(activityId)
      const { steps } = activity
      if (activity.quizId !== quizId || !activity.periods.includes(period)) {
        throw new ActivityError(400, 'INVALID_QUIZ', 'Choose a quiz for this activity and period.')
      }
      if (!Array.isArray(pictureIds) || pictureIds.length !== steps.length
          || !steps.every(step => pictureIds.includes(step.id))) {
        throw new ActivityError(400, 'INVALID_PICTURES', 'Choose each picture exactly once.')
      }
      return {
        activityId,
        quizId,
        period,
        pictureIds: [...pictureIds],
        correctByPosition: steps.map((step, index) => step.id === pictureIds[index]),
      }
    },
  }
}

module.exports = { createActivityService, ActivityError }
