const { ActivityError, createActivityService } = require('./activity.service')
const { getObject } = require('./routines')

function invalid() {
  throw new ActivityError(400, 'INVALID_ATTEMPT', 'Complete the steps for this object in order.')
}

function grade(quizId, period, mistakesByStep) {
  const totalQuestions = mistakesByStep.length
  const correctCount = mistakesByStep.filter(n => n === 0).length
  return { quizId, period, mistakesByStep, totalQuestions, correctCount,
    score: Math.round(100 * correctCount / totalQuestions) }
}

function evaluateTaps(object, { routineId, taps }) {
  if (object.routineId !== routineId || !Array.isArray(taps) || taps.length > 1000) invalid()
  const ids = object.steps.map(step => step.id)
  const mistakes = ids.map(() => 0)
  let expected = 0
  for (const id of taps) {
    if (expected === ids.length || !ids.includes(id)) invalid()
    if (id === ids[expected]) expected++
    else mistakes[expected]++
  }
  if (expected !== ids.length) invalid()
  return grade(object.quizId, object.period, mistakes)
}

async function evaluateAttempt(input) {
  if (Object.hasOwn(input, 'taps')) return evaluateTaps(await getObject(input.objectId), input)
  const result = await createActivityService().validateAttempt(input)
  return grade(result.quizId, result.period, result.correctByPosition.map(ok => ok ? 0 : 1))
}

module.exports = { evaluateAttempt, evaluateTaps }
