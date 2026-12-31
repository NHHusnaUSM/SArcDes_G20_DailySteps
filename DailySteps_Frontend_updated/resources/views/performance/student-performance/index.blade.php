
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
                <p>A summary of the learner's learning activities and assessment results.</p>
            </div>

            <div class="row g-3">

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <h3>{{ $performance['completed_activities'] ?? 0 }}</h3>
                        <p>Completed Activities</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>

                        <h3>{{ $performance['assessment_attempts'] ?? 0 }}</h3>
                        <p>Assessment Attempts</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <h3>{{ $performance['average_score'] ?? 0 }}%</h3>
                        <p>Average Score</p>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="ds-overview-card">
                        <div class="ds-overview-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <h3>{{ $totalWrongTaps }}</h3>
                        <p>Incorrect Taps</p>
                    </div>
                </div>

            </div>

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

        {{-- Learning Stage Tracking --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Learning Stages</h2>
                <p>Tracking the learner's progress through DailySteps.</p>
            </div>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-eye-fill"></i>
                        </div>

                        <h3>Object Recognition</h3>

                        <span class="ds-stage-status">
                            Tracking not available yet
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-hand-index-thumb-fill"></i>
                        </div>

                        <h3>Object Usage</h3>

                        <span class="ds-stage-status">
                            Tracking not available yet
                        </span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="ds-stage-card">
                        <div class="ds-stage-icon">
                            <i class="bi bi-clipboard-check-fill"></i>
                        </div>

                        <h3>Assessment</h3>

                        <span class="ds-stage-status">
                            {{ $performance['assessment_attempts'] ?? 0 }}
                            attempts recorded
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
                        Area to review:
                    </strong>

                    {{ $weakestDaypart['label'] }} has the lowest recorded
                    average assessment score
                    ({{ $weakestDaypart['average_score'] }}%).
                </div>

            @elseif (($performance['assessment_attempts'] ?? 0) === 0)

                <p class="text-muted">
                    Complete an assessment to identify the learner's
                    performance across different dayparts.
                </p>

            @endif

            <div class="row g-3">

                @foreach ($daypartAnalysis as $periodKey => $period)

                    <div class="col-md-6">

                        <div class="ds-period-card">

                            <div class="ds-period-heading">

                                <div class="ds-period-icon">
                                    <i class="bi {{ $period['icon'] }}"></i>
                                </div>

                                <div>
                                    <h3>{{ $period['label'] }}</h3>

                                    <p>
                                        {{ $period['completed'] }}
                                        of
                                        {{ $period['total'] }}
                                        routines completed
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
                                    aria-valuenow="{{ $period['completion_percentage'] }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>

                            </div>

                            <div class="mt-3">

                                @if ($period['average_score'] !== null)

                                    <p class="mb-1">
                                        <strong>
                                            Assessment average:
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
                                <th>Object</th>
                                <th>Attempts</th>
                                <th>Average Score</th>
                                <th>Steps with Mistakes</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($routineWeaknesses as $routine)

                                <tr>

                                    <td>
                                        {{ $routine['routine_name'] }}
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
                    Step numbers are based on the assessment sequence.
                    The current assessment records do not yet store the
                    instruction text for each mistaken step.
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

            @foreach ($recommendations as $recommendation)

                <div class="ds-activity-item mb-3">

                    <div class="ds-activity-icon">
                        <i class="bi bi-lightbulb-fill"></i>
                    </div>

                    <div class="ds-activity-info">

                        <h3>
                            {{ $recommendation['title'] }}
                        </h3>

                        <p>
                            {{ $recommendation['description'] }}
                        </p>

                    </div>

                </div>

            @endforeach

        </section>

        {{-- Assessment History --}}
        <section class="ds-detail-section mb-4">

            <div class="ds-section-heading">
                <h2>Assessment History</h2>

                <p>
                    Review the learner's previous assessment attempts.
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
                                <th>Object</th>
                                <th>Score</th>
                                <th>First-Try Correct</th>
                                <th>Wrong Taps</th>
                                <th>Duration</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach (array_reverse($assessmentHistory) as $assessment)

                                <tr>

                                    <td>
                                        {{ $assessment['date'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ ucfirst($assessment['period'] ?? '-') }}
                                    </td>

                                    <td>
                                        {{ $assessment['routine_name'] ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $assessment['object_name'] ?? '-' }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $assessment['score'] ?? 0 }}%
                                        </strong>
                                    </td>

                                    <td>
                                        {{ $assessment['first_try_correct'] ?? 0 }}
                                        /
                                        {{ $assessment['total_questions'] ?? 0 }}
                                    </td>

                                    <td>
                                        {{ $assessment['wrong_taps'] ?? 0 }}
                                    </td>

                                    <td>
                                        {{ $assessment['duration_seconds'] ?? 0 }}
                                        sec
                                    </td>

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

                    @foreach (array_reverse($activityHistory) as $activity)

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
                        No learning activity records available yet.
                    </p>

                </div>

            @endif

        </section>

    </div>

</div>

@endsection
