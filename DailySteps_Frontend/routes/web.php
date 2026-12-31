<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! session()->has(['auth_user', 'api_token'])) {
        return redirect()->route('authentication.login');
    }

    return redirect()->route(session('auth_user.role') === 'teacher'
        ? 'performance.students' : 'activity.dashboard');
});

require __DIR__.'/modules/authentication.php';
require __DIR__.'/modules/activity.php';
require __DIR__.'/modules/performance.php';
