const sum = (rows, key) => rows.reduce((total, row) => total + row[key], 0);
const average = (rows, key) => rows.length ? Math.round(sum(rows, key) / rows.length) : null;
const percentage = (n, total) => total ? Math.round(100 * n / total) : 0;

function completion(routines, attempts) {
    const dayparts = new Map();
    const counts = new Map();
    const completed = new Set();
    const milestones = [];

    for (const row of routines) {
        if (!dayparts.has(row.period)) {
            dayparts.set(row.period, {
                id: row.period, label: row.label, completed: 0, total: 0,
                completed_objects: 0, total_objects: 0
            });
        }
        if (row.object_count > 0) {
            const day = dayparts.get(row.period);
            day.total++;
            day.total_objects += row.object_count;
            counts.set(row.routine_id, row.object_count);
        }
    }

    // A guided attempt finishes the sequence, even if it took a few extra taps.
    for (const row of attempts) {
        if (!row.object_id || completed.has(row.object_id)) continue;
        completed.add(row.object_id);
        const day = dayparts.get(row.period);
        day.completed_objects++;
        const remaining = counts.get(row.routine_id) - 1;
        counts.set(row.routine_id, remaining);
        if (remaining === 0) {
            day.completed++;
            milestones.push({
                routine_name: row.routine_name,
                period: row.period,
                date: row.date,
                status: 'completed'
            });
        }
    }

    const days = [...dayparts.values()];
    for (const day of days) {
        const rows = attempts.filter(row => row.period === day.id);
        day.completion_percentage = percentage(day.completed, day.total);
        day.assessment_attempts = rows.length;
        day.average_score = average(rows, 'score');
        day.wrong_taps = sum(rows, 'wrong_taps');
    }

    const assessed = days.filter(day => day.assessment_attempts > 0);
    assessed.sort((a, b) => a.average_score - b.average_score);
    return {
        dayparts: days,
        weakest_daypart: assessed[0]?.average_score < 100 ? assessed[0] : null,
        completed_objects: completed.size,
        total_objects: sum(days, 'total_objects'),
        completed_routines: milestones.length,
        total_routines: counts.size,
        activity_history: milestones.reverse()
    };
}

function breakdown(attempts) {
    const objects = new Map();
    const steps = new Map();
    for (const row of attempts) {
        if (!objects.has(row.quiz_id)) {
            objects.set(row.quiz_id, {
                routine_name: row.routine_name, object_name: row.object_name, period: row.period,
                attempts: 0, total_score: 0, wrong_taps: 0, steps_with_mistakes: 0,
                step_mistakes: Array(row.total_questions).fill(0)
            });
        }
        const item = objects.get(row.quiz_id);
        item.attempts++;
        item.total_score += row.score;
        item.wrong_taps += row.wrong_taps;
        row.step_mistakes.forEach((n, index) => {
            if (!n) return;
            item.steps_with_mistakes++;
            item.step_mistakes[index] += n;
            if (!steps.has(index)) {
                steps.set(index, { step: index + 1, mistake_count: 0, assessment_count: 0 });
            }
            const step = steps.get(index);
            step.mistake_count += n;
            step.assessment_count++;
        });
    }
    const details = [...objects.values()];
    for (const item of details) {
        item.average_score = Math.round(item.total_score / item.attempts);
        const mostMistakes = Math.max(...item.step_mistakes);
        item.practice_step = mostMistakes ? item.step_mistakes.indexOf(mostMistakes) + 1 : null;
    }
    return {
        objects: details.sort((a, b) => a.average_score - b.average_score || b.wrong_taps - a.wrong_taps),
        steps: [...steps.values()].sort((a, b) => b.mistake_count - a.mistake_count)
    };
}

function buildReport(student, routines, history) {
    // Older results only recorded a binary outcome and points.
    const attempts = history.filter(row => row.score !== null);
    const steps = sum(attempts, 'total_questions');
    const correct = sum(attempts, 'first_try_correct');
    const daily = new Map();
    for (const row of history) {
        const date = row.date.slice(0, 10);
        if (!daily.has(date)) daily.set(date, { date, attempts: 0, correct_answers: 0, points: 0 });
        const day = daily.get(date);
        day.attempts++;
        day.correct_answers += row.is_correct;
        day.points += row.points_earned;
    }

    return {
        student,
        student_id: student.user_id,
        total_attempts: history.length,
        total_points: sum(history, 'points_earned'),
        correct_answers: sum(history, 'is_correct'),
        success_rate: percentage(sum(history, 'is_correct'), history.length),
        progress_over_time: [...daily.values()],
        scored_attempts: attempts.length,
        first_try_correct: correct,
        total_questions: steps,
        first_try_percentage: percentage(correct, steps),
        wrong_taps: sum(attempts, 'wrong_taps'),
        average_score: average(attempts, 'score'),
        average_duration: average(attempts, 'duration_seconds'),
        total_duration: sum(attempts, 'duration_seconds'),
        assessment_history: [...history].reverse(),
        ...completion(routines, attempts),
        ...breakdown(attempts)
    };
}

module.exports = { buildReport };
