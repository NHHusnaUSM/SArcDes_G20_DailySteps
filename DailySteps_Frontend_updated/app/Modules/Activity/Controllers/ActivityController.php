<?php

namespace App\Modules\Activity\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Display the Activity Dashboard.
     */
    public function dashboard()
    {
        return view('activity.dashboard.index');
    }

    /**
     * Display Daily Routines according to the selected period.
     */
    public function actRoutines($period)
    {
        $validPeriods = [
            'morning',
            'afternoon',
            'evening',
            'night'
        ];

        $period = strtolower($period);

        if (!in_array($period, $validPeriods)) {
            abort(404);
        }

        $jsonPath = storage_path('app/dummy/daily_routines.json');

        if (!file_exists($jsonPath)) {
            abort(500, 'Daily routines data file not found.');
        }

        $allRoutines = json_decode(file_get_contents($jsonPath), true);

        if (!is_array($allRoutines)) {
            abort(500, 'Unable to read daily routines data.');
        }

        $dailyRoutines = $allRoutines[$period] ?? [];

        return view('activity.routines.index', [
            'period' => $period,
            'dailyRoutines' => $dailyRoutines
        ]);
    }

    /**
     * Display objects for the selected daily routine.
     */
    public function actObjects($id)
    {
        $jsonPath = storage_path('app/dummy/daily_routines.json');

        if (!file_exists($jsonPath)) {
            abort(500, 'Daily routines data file not found.');
        }

        $allRoutines = json_decode(file_get_contents($jsonPath), true);

        if (!is_array($allRoutines)) {
            abort(500, 'Unable to read daily routines data.');
        }

        $selectedPeriod = null;
        $selectedRoutine = null;

        foreach ($allRoutines as $period => $routines) {
            foreach ($routines as $routine) {
                if ((int) $routine['id'] === (int) $id) {
                    $selectedPeriod = $period;
                    $selectedRoutine = $routine;
                    break 2;
                }
            }
        }

        if (!$selectedRoutine) {
            abort(404, 'Routine not found.');
        }

        $objects = $selectedRoutine['objects'] ?? [];

        return view('activity.object-recognition.index', [
            'selectedPeriod' => $selectedPeriod,
            'selectedRoutine' => $selectedRoutine,
            'objects' => $objects
        ]);
    }

    /**
     * Display the usage steps for a selected object.
     */
    public function actObjectUsage($id)
    {
        $jsonPath = storage_path('app/dummy/daily_routines.json');

        if (!file_exists($jsonPath)) {
            abort(500, 'Daily routines data file not found.');
        }

        $allRoutines = json_decode(file_get_contents($jsonPath), true);

        if (!is_array($allRoutines)) {
            abort(500, 'Unable to read daily routines data.');
        }

        $selectedPeriod = null;
        $selectedRoutine = null;
        $selectedObject = null;

        foreach ($allRoutines as $period => $routines) {
            foreach ($routines as $routine) {
                foreach ($routine['objects'] ?? [] as $object) {
                    if ((int) $object['id'] === (int) $id) {
                        $selectedPeriod = $period;
                        $selectedRoutine = $routine;
                        $selectedObject = $object;
                        break 3;
                    }
                }
            }
        }

        if (!$selectedObject) {
            abort(404, 'Object not found.');
        }

        $steps = $selectedObject['steps'] ?? [];

        return view('activity.object-usage.index', [
            'selectedPeriod' => $selectedPeriod,
            'selectedRoutine' => $selectedRoutine,
            'selectedObject' => $selectedObject,
            'steps' => $steps
        ]);
    }

    /**
     * Display the assessment for a selected object.
     */
    public function actAssessment($id)
    {
        $jsonPath = storage_path('app/dummy/daily_routines.json');

        if (!file_exists($jsonPath)) {
            abort(500, 'Daily routines data file not found.');
        }

        $allRoutines = json_decode(file_get_contents($jsonPath), true);

        if (!is_array($allRoutines)) {
            abort(500, 'Unable to read daily routines data.');
        }

        $selectedPeriod = null;
        $selectedRoutine = null;
        $selectedObject = null;

        foreach ($allRoutines as $period => $routines) {
            foreach ($routines as $routine) {
                foreach ($routine['objects'] ?? [] as $object) {
                    if ((int) $object['id'] === (int) $id) {
                        $selectedPeriod = $period;
                        $selectedRoutine = $routine;
                        $selectedObject = $object;
                        break 3;
                    }
                }
            }
        }

        if (!$selectedObject) {
            abort(404, 'Object not found.');
        }

        $steps = $selectedObject['steps'] ?? [];

        return view('activity.assessment.index', [
            'selectedPeriod' => $selectedPeriod,
            'selectedRoutine' => $selectedRoutine,
            'selectedObject' => $selectedObject,
            'steps' => $steps
        ]);
    }

    /**
     * Save a completed assessment result into performance.json.
     */
    public function storeAssessmentResult(Request $request)
    {
        // Only logged-in learners can submit assessment results.
        $learner = session('auth_user');

        if (
            empty($learner) ||
            ($learner['role'] ?? null) !== 'learner'
        ) {
            abort(403, 'Only learners can submit assessment results.');
        }

        // Validate the submitted assessment data.
        $validated = $request->validate([
            'routine_id' => ['required', 'integer', 'min:1'],
            'object_id' => ['required', 'integer', 'min:1'],
            'total_steps' => ['required', 'integer', 'min:1'],
            'total_taps' => ['required', 'integer', 'min:1'],
            'wrong_taps' => ['required', 'integer', 'min:0'],
            'duration_seconds' => ['required', 'integer', 'min:0'],
            'step_mistakes' => ['nullable', 'array'],
            'step_mistakes.*' => ['integer', 'min:1']
        ]);

        if ($validated['total_taps'] < $validated['total_steps']) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid assessment attempt data.'
            ], 422);
        }

        if ($validated['wrong_taps'] > $validated['total_taps']) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid number of incorrect selections.'
            ], 422);
        }

        // Retrieve the official routine and object information.
        $routinePath = storage_path('app/dummy/daily_routines.json');

        if (!file_exists($routinePath)) {
            abort(500, 'Daily routines data file not found.');
        }

        $allRoutines = json_decode(file_get_contents($routinePath), true);

        if (!is_array($allRoutines)) {
            abort(500, 'Unable to read daily routines data.');
        }

        $selectedPeriod = null;
        $selectedRoutine = null;
        $selectedObject = null;

        foreach ($allRoutines as $period => $routines) {
            foreach ($routines as $routine) {
                if ((int) $routine['id'] !== (int) $validated['routine_id']) {
                    continue;
                }

                foreach ($routine['objects'] ?? [] as $object) {
                    if ((int) $object['id'] === (int) $validated['object_id']) {
                        $selectedPeriod = $period;
                        $selectedRoutine = $routine;
                        $selectedObject = $object;
                        break 3;
                    }
                }
            }
        }

        if (!$selectedRoutine || !$selectedObject) {
            return response()->json([
                'success' => false,
                'message' => 'The selected routine or object could not be found.'
            ], 404);
        }

        // Confirm that the submitted number of steps matches the actual object.
        $actualTotalSteps = count($selectedObject['steps'] ?? []);

        if (
            $actualTotalSteps < 1 ||
            $validated['total_steps'] !== $actualTotalSteps
        ) {
            return response()->json([
                'success' => false,
                'message' => 'The submitted assessment steps are invalid.'
            ], 422);
        }

        // Calculate first-try correct steps from the mistake records.
        $stepMistakes = $validated['step_mistakes'] ?? [];

        $stepsWithMistakes = count(array_filter(
            $stepMistakes,
            fn ($mistakes) => (int) $mistakes > 0
        ));

        $firstTryCorrect = max(
            0,
            $actualTotalSteps - $stepsWithMistakes
        );

        // Calculate the score based on first-try correct answers.
        $score = (int) round(
            ($firstTryCorrect / $actualTotalSteps) * 100
        );

        $performancePath = storage_path('app/dummy/performance.json');

        if (!file_exists($performancePath)) {
            abort(500, 'Performance data file not found.');
        }

        /*
         * Lock the file while reading and updating it to reduce
         * the risk of simultaneous submissions overwriting results.
         */
        $file = fopen($performancePath, 'c+');

        if (!$file) {
            abort(500, 'Unable to access performance data.');
        }

        try {
            if (!flock($file, LOCK_EX)) {
                abort(500, 'Unable to lock performance data.');
            }

            rewind($file);

            $jsonContent = stream_get_contents($file);
            $performanceData = json_decode($jsonContent, true);

            if (!is_array($performanceData)) {
                abort(500, 'Unable to read performance data.');
            }

            $performanceData['performances'] ??= [];

            $learnerId = (int) $learner['id'];

            // Find this learner's existing performance record.
            $performanceIndex = null;

            foreach ($performanceData['performances'] as $index => $record) {
                if ((int) ($record['learner_id'] ?? 0) === $learnerId) {
                    $performanceIndex = $index;
                    break;
                }
            }

            // Create a record if this learner has no performance data yet.
            if ($performanceIndex === null) {
                $performanceData['performances'][] = [
                    'learner_id' => $learnerId,
                    'completed_activities' => 0,
                    'total_activities' => 0,
                    'assessment_attempts' => 0,
                    'average_score' => 0,
                    'routines' => [
                        'morning' => ['completed' => 0, 'total' => 0],
                        'afternoon' => ['completed' => 0, 'total' => 0],
                        'evening' => ['completed' => 0, 'total' => 0],
                        'night' => ['completed' => 0, 'total' => 0]
                    ],
                    'assessment_history' => [],
                    'activity_history' => []
                ];

                $performanceIndex = array_key_last(
                    $performanceData['performances']
                );
            }

            $record = &$performanceData['performances'][$performanceIndex];

            $record['assessment_history'] ??= [];

            $previousAttempts = (int) ($record['assessment_attempts'] ?? 0);
            $previousAverage = (float) ($record['average_score'] ?? 0);

            // Generate a unique assessment history ID for this learner.
            $historyIds = array_map(
                fn ($item) => (int) ($item['id'] ?? 0),
                $record['assessment_history']
            );

            $nextHistoryId = empty($historyIds)
                ? 1
                : max($historyIds) + 1;

            $assessmentDate = now()->toDateString();

            // Save the completed assessment.
            $record['assessment_history'][] = [
                'id' => $nextHistoryId,
                'routine_id' => (int) $selectedRoutine['id'],
                'routine_name' => $selectedRoutine['name'],
                'object_id' => (int) $selectedObject['id'],
                'object_name' => $selectedObject['name'],
                'period' => $selectedPeriod,
                'date' => $assessmentDate,
                'score' => $score,
                'correct_answers' => $firstTryCorrect,
                'total_questions' => $actualTotalSteps,
                'first_try_correct' => $firstTryCorrect,
                'total_taps' => (int) $validated['total_taps'],
                'wrong_taps' => (int) $validated['wrong_taps'],
                'duration_seconds' => (int) $validated['duration_seconds'],
                'step_mistakes' => $stepMistakes,
                'status' => 'completed'
            ];

            // Update the learner's overall assessment statistics.
            $newAttempts = $previousAttempts + 1;

            $record['assessment_attempts'] = $newAttempts;

            $record['average_score'] = (int) round(
                (
                    ($previousAverage * $previousAttempts) + $score
                ) / $newAttempts
            );

            // Write the updated JSON data.
            $updatedJson = json_encode(
                $performanceData,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
            );

            if ($updatedJson === false) {
                abort(500, 'Unable to encode performance data.');
            }

            rewind($file);
            ftruncate($file, 0);

            if (fwrite($file, $updatedJson) === false) {
                abort(500, 'Unable to save assessment results.');
            }

            fflush($file);

        } finally {
            flock($file, LOCK_UN);
            fclose($file);
        }

        return response()->json([
            'success' => true,
            'message' => 'Assessment result saved successfully.',
            'result' => [
                'score' => $score,
                'first_try_correct' => $firstTryCorrect,
                'total_steps' => $actualTotalSteps,
                'assessment_attempts' => $newAttempts
            ]
        ]);
    }
}
