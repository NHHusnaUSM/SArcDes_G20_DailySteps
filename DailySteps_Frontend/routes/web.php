<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivityController;

// Activity Routes
Route::prefix('activity')->name('activity.')->group(function () {

    // Activity Dashboard
    Route::get('/', [ActivityController::class, 'actDashboard'])
        ->name('dashboard');

    // Daily Routine Selection
    Route::get('/routines/{period}', [ActivityController::class, 'actRoutines'])
        ->name('routines');

    // Object Recognition
    Route::get('/objects/{id}', [ActivityController::class, 'actObjects'])
        ->name('objects');

    // Object Details
    Route::get('/object-details/{id}', [ActivityController::class, 'actObjDetails'])
        ->name('object.details');

    // Object Usage Instructions
    Route::get('/object-usage/{id}', [ActivityController::class, 'actObjUsage'])
        ->name('object.usage');

    // Practice
    Route::get('/practice/{id}', [ActivityController::class, 'actPractice'])
        ->name('practice');

    // Save Practice Result (silent background tracking)
    Route::post('/practice/store', [ActivityController::class, 'storePracticeResult'])
        ->name('practice.store');

    // Assessment
    Route::get('/assessment/{id}', [ActivityController::class, 'actAssessment'])
        ->name('assessment');

});