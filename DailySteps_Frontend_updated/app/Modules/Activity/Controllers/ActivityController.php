<?php

namespace App\Modules\Activity\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;

class ActivityController extends Controller
{
    /**
     * Display Activity Dashboard.
     */
    public function dashboard()
    {
        return view('activity.dashboard.index');
    }

    /**
     * Get authenticated learner's API token.
     */
    private function getApiToken()
    {
        $token = session()->get('api_token');

        if (!$token) {
            abort(401, 'Your session has expired. Please log in again.');
        }

        return $token;
    }

    /**
     * Get Learning API base URL.
     */
    private function getApiUrl()
    {
        return rtrim(config('services.dailysteps.api_url'), '/');
    }

    /**
     * Get the first available value from possible API field names.
     */
    private function getField(array $data, array $keys, $default = null)
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $data) && $data[$key] !== null) {
                return $data[$key];
            }
        }

        return $default;
    }

    /**
     * Normalise Lottie animation paths for Objects,
     * Object Usage and Assessment.
     *
     * Public files:
     * public/assets/lottie/objects/morning/...
     */
    private function normaliseAnimationPath($path)
    {
        if (empty($path)) {
            return '';
        }

        $path = ltrim($path, '/');

        // Already contains the complete public asset path.
        if (str_starts_with($path, 'assets/lottie/objects/')) {
            return $path;
        }

        // Contains assets/lottie but is missing objects/.
        if (str_starts_with($path, 'assets/lottie/')) {
            return 'assets/lottie/objects/' .
                substr($path, strlen('assets/lottie/'));
        }

        // Contains objects/ already.
        if (str_starts_with($path, 'objects/')) {
            return 'assets/lottie/' . $path;
        }

        // Database stores only the daypart and filename.
        return 'assets/lottie/objects/' . $path;
    }

    /**
     * Normalise Lottie animation paths for Routines.
     *
     * Public files:
     * public/assets/lottie/routines/morning/...
     */
    private function normaliseRoutineAnimationPath($path)
    {
        if (empty($path)) {
            return '';
        }

        $path = ltrim($path, '/');

        // Already contains the complete public asset path.
        if (str_starts_with($path, 'assets/lottie/routines/')) {
            return $path;
        }

        // Contains assets/lottie but is missing routines/.
        if (str_starts_with($path, 'assets/lottie/')) {
            return 'assets/lottie/routines/' .
                substr($path, strlen('assets/lottie/'));
        }

        // Contains routines/ already.
        if (str_starts_with($path, 'routines/')) {
            return 'assets/lottie/' . $path;
        }

        // Database stores only the daypart and filename.
        return 'assets/lottie/routines/' . $path;
    }

    /**
     * Normalise audio paths.
     */
    private function normaliseAudioPath($path)
    {
        if (empty($path)) {
            return '';
        }

        return ltrim($path, '/');
    }

    /**
     * Normalise routine data for Laravel Blade views.
     */
    private function normaliseRoutine(array $routine)
    {
        $routineId = $this->getField(
            $routine,
            ['id', 'routine_id']
        );

        $routineName = $this->getField(
            $routine,
            ['name', 'routine_name']
        );

        $routineIcon = $this->getField(
            $routine,
            ['icon', 'routine_icon'],
            '⭐'
        );

        $daypartName = $this->getField(
            $routine,
            ['daypart_name', 'daypart', 'period'],
            ''
        );

        $animation = $this->getField(
            $routine,
            ['animation', 'animation_path'],
            ''
        );

        $audio = $this->getField(
            $routine,
            ['audio', 'audio_path'],
            ''
        );

        // Routines use their own Lottie directory.
        $animationPath = $this->normaliseRoutineAnimationPath($animation);
        $audioPath = $this->normaliseAudioPath($audio);

        return array_merge($routine, [
            'id' => $routineId,
            'routine_id' => $routineId,
            'name' => $routineName ?? 'Daily Routine',
            'routine_name' => $routineName ?? 'Daily Routine',
            'icon' => $routineIcon,
            'description' => $this->getField(
                $routine,
                ['description', 'routine_description'],
                ''
            ),
            'daypart_name' => $daypartName,
            'animation' => $animationPath,
            'animation_path' => $animationPath,
            'audio' => $audioPath,
            'audio_path' => $audioPath,
        ]);
    }

    /**
     * Normalise object data for Laravel Blade views.
     */
    private function normaliseObject(array $object)
    {
        $objectId = $this->getField(
            $object,
            ['id', 'object_id']
        );

        $objectName = $this->getField(
            $object,
            ['name', 'object_name']
        );

        $animation = $this->getField(
            $object,
            ['animation', 'animation_path'],
            ''
        );

        $audio = $this->getField(
            $object,
            ['audio', 'audio_path'],
            ''
        );

        // Objects retain the original Lottie path handling.
        $animationPath = $this->normaliseAnimationPath($animation);
        $audioPath = $this->normaliseAudioPath($audio);

        return array_merge($object, [
            'id' => $objectId,
            'name' => $objectName ?? 'Learning Object',
            'description' => $this->getField(
                $object,
                ['description', 'object_description'],
                ''
            ),
            'animation' => $animationPath,
            'animation_path' => $animationPath,
            'audio' => $audioPath,
            'audio_path' => $audioPath,
        ]);
    }

    
    /**
     * Normalise object usage and assessment step data.
     */
    private function normaliseStep(array $step)
    {
        $stepNumber = $this->getField(
            $step,
            ['step', 'step_number'],
            1
        );

        $instruction = $this->getField(
            $step,
            ['instruction'],
            ''
        );

        $animation = $this->getField(
            $step,
            ['animation', 'animation_path'],
            ''
        );

        $audio = $this->getField(
            $step,
            ['audio', 'audio_path'],
            ''
        );

        $animationPath = $this->normaliseAnimationPath($animation);
        $audioPath = $this->normaliseAudioPath($audio);

        return array_merge($step, [
            'step' => (int) $stepNumber,
            'step_number' => (int) $stepNumber,
            'instruction' => $instruction,
            'animation' => $animationPath,
            'animation_path' => $animationPath,
            'audio' => $audioPath,
            'audio_path' => $audioPath,
        ]);
    }


    /**
     * Send GET request to Learning API.
     */
    private function learningApiGet($endpoint)
    {
        try {
            $response = Http::acceptJson()
                ->withToken($this->getApiToken())
                ->timeout(15)
                ->get(
                    $this->getApiUrl() . '/learning/' . ltrim($endpoint, '/')
                );

            if ($response->status() === 401) {
                abort(401, 'Your session has expired. Please log in again.');
            }

            if (!$response->successful()) {
                abort(
                    $response->status() === 404 ? 404 : 502,
                    $response->json('message')
                        ?? 'Unable to retrieve Learning data.'
                );
            }

            $result = $response->json();

            if (!($result['success'] ?? false)) {
                abort(
                    502,
                    $result['message'] ?? 'Unable to retrieve Learning data.'
                );
            }

            return $result['data'] ?? [];

        } catch (ConnectionException $e) {
            abort(
                503,
                'Unable to connect to the DailySteps backend. Please try again later.'
            );
        }
    }

    /**
     * Display Daily Routines according to selected period.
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
            abort(404, 'Invalid daypart selected.');
        }

        $dailyRoutines = $this->learningApiGet(
            'dayparts/' . $period . '/routines'
        );

        $dailyRoutines = array_map(function ($routine) {
            return $this->normaliseRoutine($routine);
        }, $dailyRoutines);

        return view('activity.routines.index', [
            'period' => $period,
            'dailyRoutines' => $dailyRoutines
        ]);
    }

    /**
     * Display objects for a selected routine.
     */
    public function actObjects($id)
    {
        $selectedRoutine = $this->learningApiGet('routines/' . $id);

        $objects = $this->learningApiGet(
            'routines/' . $id . '/objects'
        );

        $selectedRoutine = $this->normaliseRoutine($selectedRoutine);

        $objects = array_map(function ($object) {
            return $this->normaliseObject($object);
        }, $objects);

        return view('activity.object-recognition.index', [
            'selectedPeriod' => $selectedRoutine['daypart_name'] ?? '',
            'selectedRoutine' => $selectedRoutine,
            'objects' => $objects
        ]);
    }

    /**
     * Display usage steps for a selected object.
     */
    public function actObjectUsage($id)
    {
        $selectedObject = $this->learningApiGet('objects/' . $id);

        $selectedObject = $this->normaliseObject($selectedObject);

        $steps = $this->learningApiGet(
            'objects/' . $id . '/steps'
        );

        $steps = array_map(function ($step) {
            return $this->normaliseStep($step);
        }, $steps);

        $selectedRoutine = $this->learningApiGet(
            'routines/' . $selectedObject['routine_id']
        );

        $selectedRoutine = $this->normaliseRoutine($selectedRoutine);

        return view('activity.object-usage.index', [
            'selectedPeriod' => $selectedRoutine['daypart_name'] ?? '',
            'selectedRoutine' => $selectedRoutine,
            'selectedObject' => $selectedObject,
            'steps' => $steps
        ]);
    }

    /**
     * Display assessment for a selected object.
     */
    public function actAssessment($id)
    {
        $selectedObject = $this->learningApiGet('objects/' . $id);

        $selectedObject = $this->normaliseObject($selectedObject);

        $steps = $this->learningApiGet(
            'objects/' . $id . '/steps'
        );

        $steps = array_map(function ($step) {
            return $this->normaliseStep($step);
        }, $steps);

        $selectedRoutine = $this->learningApiGet(
            'routines/' . $selectedObject['routine_id']
        );

        $selectedRoutine = $this->normaliseRoutine($selectedRoutine);

        return view('activity.assessment.index', [
            'selectedPeriod' => $selectedRoutine['daypart_name'] ?? '',
            'selectedRoutine' => $selectedRoutine,
            'selectedObject' => $selectedObject,
            'steps' => $steps
        ]);
    }

    /**
     * Submit completed assessment to Node.js API.
     */
    public function storeAssessmentResult(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Verify Learner Authentication
        |--------------------------------------------------------------------------
        */

        $learner = $request->session()->get('auth_user');

        // TEMPORARY DEBUG LOG
        Log::info('Assessment learner session check', [
            'learner_id' => $learner['id'] ?? null,
            'role' => $learner['role'] ?? null,
            'has_token' => $request->session()->has('api_token')
        ]);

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
        | 4. Prepare API Request
        |--------------------------------------------------------------------------
        */

        $apiUrl = $this->getApiUrl();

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
        | 5. Submit Assessment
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
            | 6. Retrieve Assessment Result
            |--------------------------------------------------------------------------
            */

            $data = $response->json('data', []);

            $result = array_merge($data, [
                'total_steps' => $data['total_questions']
                    ?? $validated['total_steps']
            ]);

            /*
            |--------------------------------------------------------------------------
            | 7. Return Successful Response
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
