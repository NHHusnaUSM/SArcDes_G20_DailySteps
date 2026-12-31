<?php

namespace App\Modules\Performance\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    /**
     * Read data from a JSON file.
     */
    private function getJsonData(string $filename): array
    {
        $path = storage_path('app/dummy/' . $filename);

        if (!file_exists($path)) {
            return [];
        }

        $data = json_decode(file_get_contents($path), true);

        return is_array($data) ? $data : [];
    }

    /**
     * Ensure that only teachers can access performance pages.
     */
    private function getTeacher(Request $request): array
    {
        $user = $request->session()->get('auth_user');

        if (!$user || ($user['role'] ?? '') !== 'teacher') {
            abort(403, 'Only teachers can access this page.');
        }

        return $user;
    }

    /**
     * Display the teacher's assigned learners.
     */
    public function students(Request $request)
    {
        $teacher = $this->getTeacher($request);

        $users = $this->getJsonData('users.json')['users'] ?? [];

        $performances = $this->getJsonData('performance.json')['performances'] ?? [];

        $students = array_values(array_filter(
            $users,
            fn ($user) =>
                ($user['role'] ?? '') === 'learner'
                && (int) ($user['assigned_teacher_id'] ?? 0)
                    === (int) $teacher['id']
        ));

        foreach ($students as &$student) {

            $studentPerformance = collect($performances)->first(
                fn ($performance) =>
                    (int) ($performance['learner_id'] ?? 0)
                    === (int) $student['id']
            );

            $student['performance'] = $studentPerformance ?? [
                'completed_activities' => 0,
                'total_activities' => 0,
                'assessment_attempts' => 0,
                'average_score' => 0
            ];
        }

        unset($student);

        return view('performance.students.index', [
            'teacher' => $teacher,
            'students' => $students
        ]);
    }

    /**
     * Display an individual learner's performance.
     */
    public function student(Request $request, $id)
    {
        $teacher = $this->getTeacher($request);

        $users = $this->getJsonData('users.json')['users'] ?? [];

        $performances = $this->getJsonData('performance.json')['performances'] ?? [];

        // Find the selected learner.
        $student = collect($users)->first(
            fn ($user) =>
                (int) ($user['id'] ?? 0) === (int) $id
                && ($user['role'] ?? '') === 'learner'
        );

        if (!$student) {
            abort(404, 'Student not found.');
        }

        // Verify that the learner belongs to this teacher.
        if (
            (int) ($student['assigned_teacher_id'] ?? 0)
            !== (int) $teacher['id']
        ) {
            abort(403, 'You are not authorised to view this student.');
        }

        // Get learner performance.
        $performance = collect($performances)->first(
            fn ($record) =>
                (int) ($record['learner_id'] ?? 0) === (int) $id
        );

        $performance = $performance ?? [
            'completed_activities' => 0,
            'total_activities' => 0,
            'assessment_attempts' => 0,
            'average_score' => 0,
            'routines' => [],
            'assessment_history' => [],
            'activity_history' => []
        ];

        $assessmentHistory = $performance['assessment_history'] ?? [];

        /*
        |--------------------------------------------------------------------------
        | Overall Assessment Analysis
        |--------------------------------------------------------------------------
        */

        $totalWrongTaps = 0;
        $totalStepsWithMistakes = 0;
        $totalFirstTryCorrect = 0;
        $totalQuestions = 0;
        $totalDuration = 0;

        $stepMistakeAnalysis = [];

        foreach ($assessmentHistory as $assessment) {

            $totalWrongTaps += (int) ($assessment['wrong_taps'] ?? 0);

            $totalFirstTryCorrect += (int) (
                $assessment['first_try_correct'] ?? 0
            );

            $totalQuestions += (int) (
                $assessment['total_questions'] ?? 0
            );

            $totalDuration += (int) (
                $assessment['duration_seconds'] ?? 0
            );

            $stepMistakes = $assessment['step_mistakes'] ?? [];

            if (is_array($stepMistakes)) {

                foreach ($stepMistakes as $stepNumber => $mistakeCount) {

                    $mistakeCount = (int) $mistakeCount;

                    if ($mistakeCount <= 0) {
                        continue;
                    }

                    $totalStepsWithMistakes++;

                    if (!isset($stepMistakeAnalysis[$stepNumber])) {
                        $stepMistakeAnalysis[$stepNumber] = [
                            'step' => $stepNumber,
                            'mistake_count' => 0,
                            'assessment_count' => 0
                        ];
                    }

                    $stepMistakeAnalysis[$stepNumber]['mistake_count']
                        += $mistakeCount;

                    $stepMistakeAnalysis[$stepNumber]['assessment_count']++;
                }
            }
        }

        $assessmentCount = count($assessmentHistory);

        $averageDuration = $assessmentCount > 0
            ? round($totalDuration / $assessmentCount)
            : 0;

        $firstTryPercentage = $totalQuestions > 0
            ? round(($totalFirstTryCorrect / $totalQuestions) * 100)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Performance by Daypart
        |--------------------------------------------------------------------------
        */

        $periodDefinitions = [
            'morning' => [
                'label' => 'Morning',
                'icon' => 'bi-sun-fill'
            ],
            'afternoon' => [
                'label' => 'Afternoon',
                'icon' => 'bi-brightness-high-fill'
            ],
            'evening' => [
                'label' => 'Evening',
                'icon' => 'bi-sunset-fill'
            ],
            'night' => [
                'label' => 'Night',
                'icon' => 'bi-moon-stars-fill'
            ]
        ];

        $daypartAnalysis = [];

        foreach ($periodDefinitions as $periodKey => $periodInfo) {

            $routineProgress = $performance['routines'][$periodKey] ?? [];

            $completed = (int) ($routineProgress['completed'] ?? 0);
            $total = (int) ($routineProgress['total'] ?? 0);

            $periodAssessments = array_values(array_filter(
                $assessmentHistory,
                fn ($assessment) =>
                    strtolower($assessment['period'] ?? '') === $periodKey
            ));

            $periodScores = array_map(
                fn ($assessment) => (float) ($assessment['score'] ?? 0),
                $periodAssessments
            );

            $averageScore = count($periodScores) > 0
                ? round(array_sum($periodScores) / count($periodScores))
                : null;

            $periodWrongTaps = array_sum(array_map(
                fn ($assessment) => (int) ($assessment['wrong_taps'] ?? 0),
                $periodAssessments
            ));

            $percentage = $total > 0
                ? min(100, round(($completed / $total) * 100))
                : 0;

            $daypartAnalysis[$periodKey] = [
                'label' => $periodInfo['label'],
                'icon' => $periodInfo['icon'],
                'completed' => $completed,
                'total' => $total,
                'completion_percentage' => $percentage,
                'assessment_attempts' => count($periodAssessments),
                'average_score' => $averageScore,
                'wrong_taps' => $periodWrongTaps
            ];
        }

        // Identify the daypart with the lowest recorded assessment score.
        $assessedDayparts = array_filter(
            $daypartAnalysis,
            fn ($period) => $period['average_score'] !== null
        );

        $weakestDaypart = null;

        if (!empty($assessedDayparts)) {

            uasort(
                $assessedDayparts,
                fn ($a, $b) =>
                    $a['average_score'] <=> $b['average_score']
            );

            $weakestDaypart = reset($assessedDayparts);
        }

        /*
        |--------------------------------------------------------------------------
        | Routine and Object Weakness Analysis
        |--------------------------------------------------------------------------
        */

        $routineAnalysis = [];

        foreach ($assessmentHistory as $assessment) {

            $routineName = $assessment['routine_name'] ?? 'Unknown Routine';
            $objectName = $assessment['object_name'] ?? 'Unknown Object';

            $key = ($assessment['routine_id'] ?? '') . '_'
                . ($assessment['object_id'] ?? '');

            if (!isset($routineAnalysis[$key])) {

                $routineAnalysis[$key] = [
                    'routine_name' => $routineName,
                    'object_name' => $objectName,
                    'period' => $assessment['period'] ?? '',
                    'attempts' => 0,
                    'total_score' => 0,
                    'wrong_taps' => 0,
                    'steps_with_mistakes' => 0
                ];
            }

            $routineAnalysis[$key]['attempts']++;

            $routineAnalysis[$key]['total_score']
                += (float) ($assessment['score'] ?? 0);

            $routineAnalysis[$key]['wrong_taps']
                += (int) ($assessment['wrong_taps'] ?? 0);

            $mistakes = $assessment['step_mistakes'] ?? [];

            if (is_array($mistakes)) {

                foreach ($mistakes as $count) {

                    if ((int) $count > 0) {
                        $routineAnalysis[$key]['steps_with_mistakes']++;
                    }
                }
            }
        }

        foreach ($routineAnalysis as &$routine) {

            $routine['average_score'] = $routine['attempts'] > 0
                ? round($routine['total_score'] / $routine['attempts'])
                : 0;

        }

        unset($routine);

        // Lowest average score first.
        $routineWeaknesses = array_values($routineAnalysis);

        usort(
            $routineWeaknesses,
            fn ($a, $b) =>
                $a['average_score'] <=> $b['average_score']
        );

        // Most frequently mistaken steps first.
        $stepWeaknesses = array_values($stepMistakeAnalysis);

        usort(
            $stepWeaknesses,
            fn ($a, $b) =>
                $b['mistake_count'] <=> $a['mistake_count']
        );

        /*
        |--------------------------------------------------------------------------
        | Teacher Recommendations
        |--------------------------------------------------------------------------
        */

        $recommendations = [];

        if ($assessmentCount === 0) {

            $recommendations[] = [
                'title' => 'Assessment data not available',
                'description' =>
                    'Complete an assessment to identify the learner\'s strengths and areas for improvement.'
            ];

        } else {

            if ($weakestDaypart !== null) {

                $recommendations[] = [
                    'title' => 'Review ' . strtolower($weakestDaypart['label']) . ' routines',
                    'description' =>
                        'This daypart has the lowest recorded average assessment score of '
                        . $weakestDaypart['average_score']
                        . '%. Consider providing additional practice.'
                ];
            }

            if (!empty($routineWeaknesses)) {

                $weakestRoutine = $routineWeaknesses[0];

                $recommendations[] = [
                    'title' => 'Practise ' . $weakestRoutine['routine_name'],
                    'description' =>
                        'The average assessment score for '
                        . $weakestRoutine['object_name']
                        . ' is '
                        . $weakestRoutine['average_score']
                        . '%. Review the activity steps with the learner.'
                ];
            }

            if (!empty($stepWeaknesses)) {

                $weakestStep = $stepWeaknesses[0];

                $recommendations[] = [
                    'title' => 'Review frequently mistaken steps',
                    'description' =>
                        'Step '
                        . $weakestStep['step']
                        . ' has recorded mistakes '
                        . $weakestStep['mistake_count']
                        . ' times. Provide more guided practice for this step.'
                ];
            }

            if (
                $totalStepsWithMistakes === 0
                && $totalWrongTaps === 0
            ) {

                $recommendations[] = [
                    'title' => 'Continue reinforcing learning',
                    'description' =>
                        'No assessment mistakes have been recorded in the available history. Continue practising to reinforce the learner\'s skills.'
                ];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Send Data to View
        |--------------------------------------------------------------------------
        */

        return view('performance.student-performance.index', [
            'teacher' => $teacher,
            'student' => $student,
            'performance' => $performance,

            'totalWrongTaps' => $totalWrongTaps,
            'totalStepsWithMistakes' => $totalStepsWithMistakes,
            'totalFirstTryCorrect' => $totalFirstTryCorrect,
            'totalQuestions' => $totalQuestions,
            'firstTryPercentage' => $firstTryPercentage,
            'averageDuration' => $averageDuration,

            'daypartAnalysis' => $daypartAnalysis,
            'weakestDaypart' => $weakestDaypart,

            'routineWeaknesses' => $routineWeaknesses,
            'stepWeaknesses' => $stepWeaknesses,

            'recommendations' => $recommendations
        ]);
    }
}
