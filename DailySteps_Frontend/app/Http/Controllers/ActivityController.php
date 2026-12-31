<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // Activity - Dashboard
    public function actDashboard()
    {
        return view('activity.actDashboard');
    }

    // Activity - Daily Routine Selection
    public function actRoutines($period)
    {
        $filePath = storage_path('app/dummy/daily_routines.json');

        if (!File::exists($filePath)) {
            abort(404, 'Daily routines JSON file not found.');
        }

        $json = File::get($filePath);
        $routines = json_decode($json, true);

        if (!isset($routines[$period])) {
            abort(404, 'Selected time period not found.');
        }

        $dailyRoutines = $routines[$period];

        return view('activity.actRoutines', compact('period', 'dailyRoutines'));
    }

    // Activity - Object Recognition
    public function actObjects($id)
    {
        $filePath = storage_path('app/dummy/daily_routines.json');
        $json = File::get($filePath);
        $routines = json_decode($json, true);

        $selectedRoutine = null;
        $selectedPeriod = null;

        foreach ($routines as $period => $dailyRoutines) {
            foreach ($dailyRoutines as $routine) {
                if ($routine['id'] == $id) {
                    $selectedRoutine = $routine;
                    $selectedPeriod = $period;
                    break 2;
                }
            }
        }

        if (!$selectedRoutine) {
            abort(404, 'Routine not found.');
        }

        $objects = $selectedRoutine['objects'];

        return view('activity.actObjects', compact(
            'selectedRoutine',
            'selectedPeriod',
            'objects'
        ));
    }

    // Activity - Object Details
    public function actObjDetails($id)
    {
        return view('activity.actObjDetails', compact('id'));
    }

    // Activity - Object Usage Instructions
    public function actObjUsage($id)
    {
        $filePath = storage_path('app/dummy/daily_routines.json');

        if (!File::exists($filePath)) {
            abort(404, 'Daily routines JSON file not found.');
        }

        $json = File::get($filePath);
        $routines = json_decode($json, true);

        if (!is_array($routines)) {
            abort(500, 'Invalid daily routines JSON data.');
        }

        $selectedObject = null;
        $selectedRoutine = null;
        $selectedPeriod = null;

        foreach ($routines as $period => $dailyRoutines) {
            foreach ($dailyRoutines as $routine) {
                foreach ($routine['objects'] ?? [] as $object) {
                    if ($object['id'] == $id) {
                        $selectedObject = $object;
                        $selectedRoutine = $routine;
                        $selectedPeriod = $period;
                        break 3;
                    }
                }
            }
        }

        if (!$selectedObject) {
            abort(404, 'Object not found.');
        }

        $steps = $selectedObject['steps'] ?? [];

        return view('activity.actObjUsage', compact(
            'selectedObject',
            'selectedRoutine',
            'selectedPeriod',
            'steps'
        ));
    }

    // Activity - Practice & Assessment
    public function actPractice($id)
    {
        $filePath = storage_path('app/dummy/daily_routines.json');

        if (!File::exists($filePath)) {
            abort(404, 'Daily routines JSON file not found.');
        }

        $json = File::get($filePath);
        $routines = json_decode($json, true);

        if (!is_array($routines)) {
            abort(500, 'Invalid daily routines JSON data.');
        }

        $selectedObject = null;
        $selectedRoutine = null;
        $selectedPeriod = null;

        foreach ($routines as $period => $dailyRoutines) {
            foreach ($dailyRoutines as $routine) {
                foreach ($routine['objects'] ?? [] as $object) {
                    if ($object['id'] == $id) {
                        $selectedObject = $object;
                        $selectedRoutine = $routine;
                        $selectedPeriod = $period;
                        break 3;
                    }
                }
            }
        }

        if (!$selectedObject) {
            abort(404, 'Object not found.');
        }

        $steps = $selectedObject['steps'] ?? [];

        return view('activity.actPractice', compact(
            'selectedObject',
            'selectedRoutine',
            'selectedPeriod',
            'steps'
        ));
    }

    // Save Practice Attempt to storage/app/dummy/practice_results.json
    public function storePracticeResult(Request $request)
    {
        $data = $request->validate([
            'routine_id'        => 'required|integer',
            'routine_name'      => 'required|string',
            'object_id'         => 'required|integer',
            'object_name'       => 'required|string',
            'total_steps'       => 'required|integer',
            'first_try_correct' => 'required|integer',
            'total_taps'        => 'required|integer',
            'wrong_taps'        => 'required|integer',
            'duration_seconds'  => 'required|integer',
            'step_mistakes'     => 'nullable|array',
        ]);

        $data['student_id'] = auth()->id() ?? null;
        $data['completed_at'] = now()->toDateTimeString();

        $resultsPath = storage_path('app/dummy/practice_results.json');
        $directory = dirname($resultsPath);

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $results = [];
        if (File::exists($resultsPath)) {
            $decoded = json_decode(File::get($resultsPath), true);
            if (is_array($decoded)) {
                $results = $decoded;
            }
        }

        $results[] = $data;

        File::put($resultsPath, json_encode($results, JSON_PRETTY_PRINT));

        return response()->json([
            'status' => 'saved',
            'record' => $data,
        ]);
    }

    // Activity - Assessment
    public function actAssessment($id)
    {
        return view('activity.actAssessment', compact('id'));
    }
}