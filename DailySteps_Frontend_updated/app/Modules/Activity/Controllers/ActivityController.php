<?php

namespace App\Modules\Activity\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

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
     * Submit a completed assessment to the Node.js API.
     */
    public function storeAssessmentResult(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Verify Learner Authentication
        |--------------------------------------------------------------------------
        */

        $learner = $request->session()->get('auth_user');

        if (
            !$learner ||
            ($learner['role'] ?? '') !== 'learner'
        ) {
            abort(403, 'Only learners can submit assessment results.');
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Retrieve API Token
        |--------------------------------------------------------------------------
        */

        $token = $request->session()->get('api_token');

        if (!$token) {
            abort(401, 'Your session has expired. Please log in again.');
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Validate Assessment Data
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | 4. Prepare Node.js API Request
        |--------------------------------------------------------------------------
        */

        $apiUrl = rtrim(
            config('services.dailysteps.api_url'),
            '/'
        );

        $payload = [
            'routine_id' => (int) $validated['routine_id'],
            'object_id' => (int) $validated['object_id'],
            'total_steps' => (int) $validated['total_steps'],
            'total_taps' => (int) $validated['total_taps'],
            'wrong_taps' => (int) $validated['wrong_taps'],
            'duration_seconds' => (int) $validated['duration_seconds'],
            'step_mistakes' => $validated['step_mistakes'] ?? []
        ];

        /*
        |--------------------------------------------------------------------------
        | 5. Submit Assessment to Node.js Backend
        |--------------------------------------------------------------------------
        */

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->timeout(15)
                ->post(
                    $apiUrl . '/assessment/submit',
                    $payload
                );

            /*
            |--------------------------------------------------------------------------
            | 6. Handle Node.js API Errors
            |--------------------------------------------------------------------------
            */

            if (!$response->successful()) {

                if ($response->status() === 401) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your session has expired. Please log in again.'
                    ], 401);
                }

                return response()->json([
                    'success' => false,
                    'message' => $response->json('message')
                        ?? 'Unable to save assessment results.'
                ], $response->status());
            }

            /*
            |--------------------------------------------------------------------------
            | 7. Retrieve Saved Assessment Result
            |--------------------------------------------------------------------------
            */

            $data = $response->json('data', []);

            $result = array_merge($data, [
                'total_steps' => $data['total_questions']
                    ?? $validated['total_steps']
            ]);

            /*
            |--------------------------------------------------------------------------
            | 8. Return Successful Response
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'success' => true,
                'message' => $response->json('message')
                    ?? 'Assessment result saved successfully.',
                'result' => $result,
                'data' => $data
            ]);

        } catch (ConnectionException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Unable to connect to the DailySteps backend. Please try again later.'
            ], 503);
        }
    }
}
