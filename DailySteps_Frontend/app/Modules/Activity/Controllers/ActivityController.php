<?php

namespace App\Modules\Activity\Controllers;

use App\Http\Controllers\Controller;
use App\Services\DailyStepsApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    private DailyStepsApi $api;

    public function __construct(DailyStepsApi $api)
    {
        $this->api = $api;
    }

    public function dashboard(): View
    {
        return view('activity.dashboard.index', [
            'periods' => $this->api->data('/activity/periods'),
        ]);
    }

    public function actRoutines(string $period): View
    {
        return view('activity.routines.index', [
            'period' => $period,
            'dailyRoutines' => $this->api->data('/activity/routines', ['period' => $period]),
        ]);
    }

    public function actObjects(string $id): View
    {
        $routine = $this->api->data("/activity/routines/{$id}");

        return view('activity.object-recognition.index', [
            'selectedPeriod' => $routine['period'],
            'selectedRoutine' => $routine,
            'objects' => $routine['objects'],
        ]);
    }

    public function actObjectUsage(string $id): View
    {
        return view('activity.object-usage.index', $this->lesson($id));
    }

    public function actAssessment(string $id): View
    {
        return view('activity.assessment.index', $this->lesson($id));
    }

    private function lesson(string $id): array
    {
        $object = $this->api->data("/activity/objects/{$id}");

        return [
            'selectedPeriod' => $object['period'],
            'selectedRoutine' => ['id' => $object['routineId'], 'name' => $object['routineName']],
            'selectedObject' => $object,
            'steps' => $object['steps'],
        ];
    }

    public function storeAssessmentResult(Request $request): JsonResponse
    {
        $rules = [
            'attemptId' => ['required', 'uuid:4'],
            'routineId' => ['required', 'integer', 'min:1'],
            'objectId' => ['required', 'integer', 'min:1'],
            'durationSeconds' => ['required', 'integer', 'between:0,86400'],
            'taps' => ['required', 'array', 'list', 'min:3', 'max:1000'],
        ];

        // The API derives the learner from the session and calculates the score.
        if (array_diff_key($request->except('_token'), $rules)) {
            return response()->json(['message' => 'Unexpected assessment fields.'], 422);
        }

        $attempt = $request->validate($rules + [
            'taps.*' => ['required', 'string', 'size:6'],
        ]);

        $response = $this->api->post('/performance/result', $attempt);

        return response()->json($response->json(), $response->status());
    }
}
