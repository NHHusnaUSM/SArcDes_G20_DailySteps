
<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Authentication\Controllers\AuthenticationController;

Route::controller(AuthenticationController::class)
    ->prefix('auth')
    ->name('authentication.')
    ->group(function () {

        // Login
        Route::get('/login', 'showLogin')
            ->name('login');

        Route::post('/login', 'login')
            ->name('login.submit');

        // Registration
        Route::get('/register', 'showRegister')
            ->name('register');

        Route::post('/register', 'register')
            ->name('register.submit');

        // Logout
        Route::post('/logout', 'logout')
            ->name('logout');
    });
