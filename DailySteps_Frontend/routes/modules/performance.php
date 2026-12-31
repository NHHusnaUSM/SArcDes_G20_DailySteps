<?php

use App\Modules\Performance\Controllers\PerformanceController;
use Illuminate\Support\Facades\Route;

Route::middleware('daily.role:teacher')
    ->prefix('performance')
    ->name('performance.')
    ->controller(PerformanceController::class)
    ->group(function () {
        Route::get('/students', 'students')->name('students');
        Route::get('/students/{id}', 'student')->whereUuid('id')->name('student');
    });
