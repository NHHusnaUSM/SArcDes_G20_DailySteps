@extends('layouts.webapp')

@section('title', 'Student Performance | DailySteps')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/performance/student-performance.css') }}">
@endpush

@section('content')

<div class="ds-performance-page py-4 py-md-5 flex-grow-1">

    <div class="container">

        {{-- Back Button --}}
        <a href="{{ route('performance.students') }}" class="ds-back-link">
            <i class="bi bi-arrow-left"></i>
            Back to Student List
        </a>

        {{-- Student Header --}}
        <div class="ds-detail-header mt-4 mb-4">

            <div class="ds-detail-avatar">
                <i class="bi bi-person-fill"></i>
            </div>

            <div>
                <span class="ds-performance-label">
                    STUDENT PERFORMANCE
                </span>

                <h1>{{ $student['name'] }}</h1>

                <p>{{ $student['email'] }}</p>
            </div>

        </div>

        {{-- Overall Performance --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Overall Performance</h2>
                <p>Progress includes each object once, even when the learner tries again.</p>
            </div>

            <div class="row g-3">

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <h3>{{ $performance['completed_objects'] }}/{{ $performance['total_objects'] }}</h3>
                        <p>Objects Completed</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <h3>{{ $performance['total_attempts'] }}</h3>
                        <p>Assessment Attempts</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <h3>{{ $performance['average_score'] === null ? '—' : $performance['average_score'].'%' }}</h3>
                        <p>Average Score</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <h3>{{ $performance['wrong_taps'] }}</h3>
                        <p>Incorrect Taps</p>
                    </div>
                </div>

            </div>

            @if ($performance['scored_attempts'] < $performance['total_attempts'])
                <p class="mt-3 mb-0">Earlier results count toward attempts and points. Score, time and accuracy use attempts with recorded step details.</p>
            @endif

            {{-- Assessment Accuracy --}}
            <div class="mt-4">

                <h3 class="ds-subsection-title">
                    First-Try Accuracy
                </h3>

                @if ($totalQuestions > 0)

                    <div class="d-flex justify-content-between mb-2">
                        <span>
                            {{ $totalFirstTryCorrect }} of {{ $totalQuestions }}
                            steps correct on the first try
                        </span>

                        <strong>{{ $firstTryPercentage }}%</strong>
                    </div>

                    <div class="progress ds-detail-progress">
                        <div
                            class="progress-bar"
                            style="width: {{ $firstTryPercentage }}%"
                            role="progressbar"
                            aria-label="First-try accuracy"
                            aria-valuenow="{{ $firstTryPercentage }}"
                            aria-valuemin="0"
                            aria-valuemax="100">
                        </div>
                    </div>

                @else

                    <p class="text-muted mb-0">
                        No completed assessment data available yet.
                    </p>

                @endif

            </div>

        </section>

        {{-- Learning Progress --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Learning Progress</h2>
                <p>A routine is complete when the learner finishes every object assessment in it.</p>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>

                        <h3>Routines Completed</h3>

                        <span class="ds-stage-status">
                            {{ $performance['completed_routines'] }} of {{ $performance['total_routines'] }}
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-stopwatch-fill"></i>
                        </div>

                        <h3>Assessment Time</h3>

                        <span class="ds-stage-status">
                            @if ($performance['average_duration'] === null)
                                No time recorded
                            @else
                                {{ $performance['total_duration'] }} seconds total
                                &middot; {{ $performance['average_duration'] }} seconds per attempt
                            @endif
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-clipboard-check-fill"></i>
                        </div>

                        <h3>Points Earned</h3>

                        <span class="ds-stage-status">
                            {{ $performance['total_points'] }} points
                        </span>
                    </div>
                </div>

            </div>

        </section>

        {{-- Performance by Daypart --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Performance by Time of Day</h2>

                <p>
                    Identify which daily routines may need additional practice.
                </p>
            </div>

            @if ($weakestDaypart)

                <div class="alert alert-warning mb-4">
                    <strong>
                        <i class="bi bi-exclamation-circle"></i>
                        Area to review
                    </strong>

                    {{ $weakestDaypart['label'] }} has the lowest recorded
                    average assessment score
                    ({{ $weakestDaypart['average_score'] }}%).
                </div>

            @elseif ($performance['scored_attempts'] === 0)

                <p class="text-muted">
                    Complete an assessment to identify the learner's
                    performance across different dayparts.
                </p>

            @endif

            <div class="row g-3">

                @php
                    $icons = ['morning' => 'bi-sun-fill', 'afternoon' => 'bi-brightness-high-fill', 'evening' => 'bi-sunset-fill', 'night' => 'bi-moon-stars-fill'];
                @endphp
                @foreach ($daypartAnalysis as $period)

                    <div class="col-md-6">

                        <div class="ds-period-card">

                            <div class="ds-period-heading">

                                <div class="ds-period-icon">
                                    <i class="bi {{ $icons[$period['id']] ?? 'bi-clock' }}"></i>
                                </div>

                                <div>
                                    <h3>{{ $period['label'] }}</h3>

                                    <p>
                                        {{ $period['completed'] }}
                                        of
                                        {{ $period['total'] }}
                                        routines completed
                                        &middot; {{ $period['completed_objects'] }} of {{ $period['total_objects'] }} objects
                                    </p>
                                </div>

                                <strong>
                                    {{ $period['completion_percentage'] }}%
                                </strong>

                            </div>

                            <div class="progress ds-detail-progress">

                                <div
                                    class="progress-bar"
                                    style="width: {{ $period['completion_percentage'] }}%"
                                    role="progressbar"
                                    aria-label="{{ $period['label'] }} routines completed"
                                    aria-valuenow="{{ $period['completion_percentage'] }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>

                            </div>

                            <div class="mt-3">

                                @if ($period['average_score'] !== null)

                                    <p class="mb-1">
                                        <strong>
                                            Assessment average
                                            {{ $period['average_score'] }}%
                                        </strong>
                                    </p>

                                    <p class="text-muted small mb-0">
                                        {{ $period['assessment_attempts'] }}
                                        assessment attempts
                                        &middot;
                                        {{ $period['wrong_taps'] }}
                                        incorrect taps
                                    </p>

                                @else

                                    <p class="text-muted small mb-0">
                                        No assessment records for this daypart yet.
                                    </p>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        {{-- Learning Weaknesses --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Learning Strengths and Areas for Improvement</h2>

                <p>
                    Identify routines and steps that may require additional support.
                </p>
            </div>

            {{-- Routine and Object Weaknesses --}}
            <h3 class="ds-subsection-title">
                Routine and Object Performance
            </h3>

            @if (count($routineWeaknesses) > 0)

                <div class="table-responsive">

                    <table class="table ds-history-table align-middle">

                        <thead>
                            <tr>
                                <th>Routine</th>
                                <th>Object or quiz</th>
                                <th>Attempts</th>
                                <th>Average Score</th>
                                <th>Steps with Mistakes</th>
                                <th>Wrong Taps</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($routineWeaknesses as $routine)

                                <tr>

                                    <td>
                                        {{ ucfirst($routine['period']) }} &middot; {{ $routine['routine_name'] ?? 'Five-picture quiz' }}
                                    </td>

                                    <td>
                                        {{ $routine['object_name'] }}
                                    </td>

                                    <td>
                                        {{ $routine['attempts'] }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $routine['average_score'] }}%
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $routine['steps_with_mistakes'] }}
                                    </td>
                                    <td>{{ $routine['wrong_taps'] }}</td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <p class="text-muted small">
                    Lower average scores indicate routines that may need
                    more practice. Results are based on recorded assessments.
                </p>

            @else

                <div class="ds-empty-history">
                    <i class="bi bi-bar-chart"></i>
                    <p>No routine assessment analysis available yet.</p>
                </div>

            @endif

            <hr class="my-4">

            {{-- Frequently Mistaken Steps --}}
            <h3 class="ds-subsection-title">
                Frequently Mistaken Steps
            </h3>

            @if (count($stepWeaknesses) > 0)

                <div class="table-responsive">

                    <table class="table ds-history-table align-middle">

                        <thead>
                            <tr>
                                <th>Step Number</th>
                                <th>Total Mistakes</th>
                                <th>Assessments Affected</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($stepWeaknesses as $step)

                                <tr>

                                    <td>
                                        Step {{ $step['step'] }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $step['mistake_count'] }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $step['assessment_count'] }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <p class="text-muted small">
                    Each row combines the same step position across all assessed objects. Repeated wrong taps count as separate mistakes.
                </p>

            @else

                <div class="ds-empty-history">
                    <i class="bi bi-check-circle"></i>
                    <p>
                        No step mistakes have been recorded in the available
                        assessment history.
                    </p>
                </div>

            @endif

        </section>

        {{-- Teacher Recommendations --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Suggested Teaching Actions</h2>

                <p>
                    Suggested areas for the teacher to review based on
                    recorded learner performance.
                </p>
            </div>

            <div class="ds-activity-item mb-3">
                <div class="ds-activity-icon">
                    <i class="bi bi-lightbulb-fill"></i>
                </div>
                <div class="ds-activity-info">
                    @if (!$performance['scored_attempts'])
                        <h3>Start with one object</h3>
                        <p>Guide the learner through an assessment to see which steps need practice.</p>
                    @elseif ($performance['wrong_taps'] === 0)
                        <h3>Keep practising</h3>
                        <p>Every recorded step was correct on the first try. Try another routine together.</p>
                    @else
                        @php
                            $practice = $routineWeaknesses[0];
                        @endphp
                        <h3>Practise {{ $practice['object_name'] }} together</h3>
                        <p>
                            {{ ucfirst($practice['period']) }} &middot; {{ $practice['routine_name'] ?? 'Five-picture quiz' }}.
                            The learner averaged {{ $practice['average_score'] }}% on this exercise.
                            Demonstrate step {{ $practice['practice_step'] }} again.
                            The learner made the most mistakes at this step in this exercise.
                        </p>
                    @endif
                </div>
            </div>

        </section>

        {{-- Assessment History --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Assessment History</h2>

                <p>
                    Each attempt records its own score and time. Multiple mistakes on one step only reduce the first-try count once.
                </p>
            </div>

            @php
                $assessmentHistory = $performance['assessment_history'] ?? [];
            @endphp

            @if (count($assessmentHistory) > 0)

                <div class="table-responsive">

                    <table class="table ds-history-table align-middle">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Daypart</th>
                                <th>Routine</th>
                                <th>Object or quiz</th>
                                <th>Score</th>
                                <th>First-Try Correct</th>
                                <th>Wrong Taps</th>
                                <th>Mistakes by Step</th>
                                <th>Duration</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($assessmentHistory as $assessment)

                                <tr>

                                    <td>
                                        {{ $assessment['date'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ ucfirst($assessment['period'] ?? '-') }}
                                    </td>

                                    <td>
                                        {{ $assessment['routine_name'] ?? 'Five-picture quiz' }}
                                    </td>

                                    <td>
                                        {{ $assessment['object_name'] ?? '-' }}
                                    </td>

                                    @if ($assessment['score'] === null)
                                        <td colspan="5">
                                            Earlier result &middot; {{ $assessment['is_correct'] ? 'Correct' : 'Incorrect' }}
                                            &middot; {{ $assessment['points_earned'] }} points
                                        </td>
                                    @else
                                        <td><strong>{{ $assessment['score'] }}%</strong></td>
                                        <td>{{ $assessment['first_try_correct'] }}/{{ $assessment['total_questions'] }}</td>
                                        <td>{{ $assessment['wrong_taps'] }}</td>
                                        <td>
                                            @if ($assessment['wrong_taps'])
                                                @foreach ($assessment['step_mistakes'] as $index => $count)
                                                    @if ($count)
                                                        <div>Step {{ $index + 1 }} &middot; {{ $count }}</div>
                                                    @endif
                                                @endforeach
                                            @else
                                                None
                                            @endif
                                        </td>
                                        <td>{{ $assessment['duration_seconds'] }} sec</td>
                                    @endif

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="ds-empty-history">
                    <i class="bi bi-clipboard"></i>

                    <p>
                        No assessment records available yet.
                    </p>
                </div>

            @endif

        </section>

        {{-- Learning Activity History --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Learning Activity History</h2>

                <p>
                    A record of the learner's completed daily routines.
                </p>
            </div>

            @php
                $activityHistory = $performance['activity_history'] ?? [];
            @endphp

            @if (count($activityHistory) > 0)

                <div class="ds-activity-history">

                    @foreach ($activityHistory as $activity)

                        <div class="ds-activity-item">

                            <div class="ds-activity-icon">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>

                            <div class="ds-activity-info">

                                <h3>
                                    {{ $activity['routine_name'] ?? 'Daily Routine' }}
                                </h3>

                                <p>
                                    {{ ucfirst($activity['period'] ?? '') }}
                                    &middot;
                                    {{ $activity['date'] ?? '-' }}
                                </p>

                            </div>

                            <span class="ds-status-badge">
                                {{ ucfirst($activity['status'] ?? 'unknown') }}
                            </span>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="ds-empty-history">

                    <i class="bi bi-calendar-check"></i>

                    <p>
                        No complete routines yet. Finish all objects in a routine to see it here.
                    </p>

                </div>

            @endif

        </section>

    </div>

</div>

@endsection
