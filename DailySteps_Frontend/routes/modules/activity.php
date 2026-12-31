<?php

use App\Modules\Activity\Controllers\ActivityController;
use Illuminate\Support\Facades\Route;

Route::prefix('activity')
    ->name('activity.')
    ->middleware('daily.role:learner')
    ->controller(ActivityController::class)
    ->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');

        Route::get('/routines/{period}', 'actRoutines')
            ->whereIn('period', ['morning', 'afternoon', 'evening', 'night'])
            ->name('routines');

        Route::get('/objects/{id}', 'actObjects')->whereNumber('id')->name('objects');
        Route::get('/object-usage/{id}', 'actObjectUsage')->whereNumber('id')->name('object.usage');
        Route::get('/assessment/{id}', 'actAssessment')->whereNumber('id')->name('assessment');
        Route::post('/assessment/store', 'storeAssessmentResult')->name('assessment.store');
    });
