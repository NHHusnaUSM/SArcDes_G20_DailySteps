
<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Activity\Controllers\ActivityController;

/*
|--------------------------------------------------------------------------
| Activity Module Routes
|--------------------------------------------------------------------------
*/

Route::prefix('activity')
    ->name('activity.')
    ->controller(ActivityController::class)
    ->group(function () {

        // Activity Dashboard
        Route::get('/dashboard', 'dashboard')
            ->name('dashboard');

        // Daily Routines by Time of Day
        Route::get('/routines/{period}', 'actRoutines')
            ->name('routines');

        Route::get('/objects/{id}', 'actObjects')
            ->name('objects');

        Route::get('/object-usage/{id}', 'actObjectUsage')
            ->name('object.usage');

        Route::get('/assessment/{id}', 'actAssessment')
            ->name('assessment');

        Route::post('/assessment/store', 'storeAssessmentResult')
            ->name('assessment.store');

    });
