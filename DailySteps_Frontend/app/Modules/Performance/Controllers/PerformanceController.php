<?php

namespace App\Modules\Performance\Controllers;

use App\Http\Controllers\Controller;
use App\Services\DailyStepsApi;
use Illuminate\View\View;

class PerformanceController extends Controller
{
    public function __construct(private DailyStepsApi $api) {}

    public function students(): View
    {
        return view('performance.students.index', [
            'teacher' => session('auth_user'),
            'students' => $this->api->data('/performance/students'),
        ]);
    }

    public function student(string $id): View
    {
        $report = $this->api->data("/performance/report/{$id}");

        return view('performance.student-performance.index', [
            'student' => $report['student'],
            'performance' => $report,
            'totalQuestions' => $report['total_questions'],
            'totalFirstTryCorrect' => $report['first_try_correct'],
            'firstTryPercentage' => $report['first_try_percentage'],
            'daypartAnalysis' => $report['dayparts'],
            'weakestDaypart' => $report['weakest_daypart'],
            'routineWeaknesses' => $report['objects'],
            'stepWeaknesses' => $report['steps'],
        ]);
    }
}
