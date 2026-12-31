<?php

namespace App\Modules\Performance\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class PerformanceController extends Controller
{
    /**
     * Get the Node.js API base URL.
     */
    private function apiUrl(): string
    {
        return rtrim(config('services.dailysteps.api_url'), '/');
    }

    /**
     * Ensure that only authenticated teachers can access performance pages.
     */
    private function getTeacher(Request $request): array
    {
        $user = $request->session()->get('auth_user');

        if (!$user || ($user['role'] ?? '') !== 'teacher') {
            abort(403, 'Only teachers can access this page.');
        }

        if (!$request->session()->has('api_token')) {
            abort(401, 'Your session has expired. Please log in again.');
        }

        return $user;
    }

    /**
     * Create an authenticated request to the Node.js API.
     */
    private function apiRequest(Request $request)
    {
        return Http::acceptJson()
            ->withToken($request->session()->get('api_token'))
            ->timeout(15);
    }

    /**
     * Display the teacher's assigned learners.
     */
    public function students(Request $request)
    {
        $teacher = $this->getTeacher($request);

        try {
            $response = $this->apiRequest($request)
                ->get($this->apiUrl() . '/performance/students');

            if (!$response->successful()) {
                abort(
                    $response->status() === 401 ? 401 : 502,
                    'Unable to retrieve student performance. Please try again.'
                );
            }

            // Node.js returns the student list directly inside data.
            $students = $response->json('data', []);

            if (!is_array($students)) {
                $students = [];
            }

            return view('performance.students.index', [
                'teacher' => $teacher,
                'students' => $students
            ]);

        } catch (ConnectionException $e) {
            abort(
                503,
                'Unable to connect to the DailySteps backend. Please try again later.'
            );
        }
    }

    /**
     * Display an individual learner's performance.
     */
    public function student(Request $request, $id)
    {
        $teacher = $this->getTeacher($request);

        try {
            $response = $this->apiRequest($request)
                ->get(
                    $this->apiUrl() . '/performance/students/' . (int) $id
                );

            if (!$response->successful()) {

                if ($response->status() === 404) {
                    abort(404, 'Student not found or not assigned to this teacher.');
                }

                if ($response->status() === 403) {
                    abort(403, 'You are not authorised to view this student.');
                }

                if ($response->status() === 401) {
                    abort(401, 'Your session has expired. Please log in again.');
                }

                abort(
                    502,
                    'Unable to retrieve student performance. Please try again.'
                );
            }

            // Retrieve the complete performance response.
            $data = $response->json('data', []);

            $student = $data['student'] ?? [];

            $performance = $data['performance'] ?? [];

            /*
            |--------------------------------------------------------------------------
            | Overall Assessment Analysis
            |--------------------------------------------------------------------------
            */

            $totalWrongTaps = (int) ($data['totalWrongTaps'] ?? 0);

            $totalFirstTryCorrect = (int) (
                $data['totalFirstTryCorrect'] ?? 0
            );

            $totalQuestions = (int) (
                $data['totalQuestions'] ?? 0
            );

            $averageDuration = (int) (
                $data['averageDuration'] ?? 0
            );

            $firstTryPercentage = (int) (
                $data['firstTryPercentage'] ?? 0
            );

            $assessmentHistory = $performance['assessment_history'] ?? [];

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

                // Find the corresponding daypart analysis from Node.js.
                $periodData = collect(
                    $data['daypartAnalysis'] ?? []
                )->first(
                    fn ($item) =>
                        strtolower($item['period'] ?? '') === $periodKey
                );

                $periodData = $periodData ?? [];

                $daypartAnalysis[$periodKey] = [
                    'label' => $periodInfo['label'],
                    'icon' => $periodInfo['icon'],

                    'completed' => (int) (
                        $periodData['routines_completed'] ?? 0
                    ),

                    'total' => (int) (
                        $periodData['total_routines'] ?? 0
                    ),

                    'completion_percentage' => (int) (
                        $periodData['completion_percentage'] ?? 0
                    ),

                    'assessment_attempts' => (int) (
                        $periodData['assessment_attempts'] ?? 0
                    ),

                    'average_score' => $periodData['average_score'] ?? null,

                    'wrong_taps' => (int) (
                        $periodData['wrong_taps'] ?? 0
                    )
                ];
            }

            $weakestDaypart = $data['weakestDaypart'] ?? null;

            /*
            |--------------------------------------------------------------------------
            | Routine and Object Weakness Analysis
            |--------------------------------------------------------------------------
            */

            $routineWeaknesses = $data['routineWeaknesses'] ?? [];

            /*
            |--------------------------------------------------------------------------
            | Frequently Mistaken Steps
            |--------------------------------------------------------------------------
            |
            | Node.js uses step_number.
            | The existing Laravel Blade view expects step.
            |
            */

            $stepWeaknesses = collect(
                $data['stepWeaknesses'] ?? []
            )->map(function ($step) {

                return [
                    'step' => $step['step_number'] ?? null,

                    'mistake_count' => (int) (
                        $step['mistake_count'] ?? 0
                    ),

                    'assessment_count' => (int) (
                        $step['assessment_count'] ?? 0
                    )
                ];

            })->values()->all();

            /*
            |--------------------------------------------------------------------------
            | Teacher Recommendations
            |--------------------------------------------------------------------------
            */

            $recommendations = $data['recommendations'] ?? [];

            /*
            |--------------------------------------------------------------------------
            | Send Data to Existing Blade View
            |--------------------------------------------------------------------------
            */

            return view('performance.student-performance.index', [

                'teacher' => $teacher,

                'student' => $student,

                'performance' => $performance,

                'totalWrongTaps' => $totalWrongTaps,

                'totalStepsWithMistakes' => count(
                    array_filter(
                        $stepWeaknesses,
                        fn ($step) => $step['mistake_count'] > 0
                    )
                ),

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

        } catch (ConnectionException $e) {

            abort(
                503,
                'Unable to connect to the DailySteps backend. Please try again later.'
            );
        }
    }
}
