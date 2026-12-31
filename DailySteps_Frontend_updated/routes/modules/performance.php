
<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Performance\Controllers\PerformanceController;

Route::prefix('performance')
    ->name('performance.')
    ->controller(PerformanceController::class)
    ->group(function () {

        Route::get('/students', 'students')
            ->name('students');

        Route::get('/students/{id}', 'student')
            ->name('student');

    });
