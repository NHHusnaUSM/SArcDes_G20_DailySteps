<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DailyRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->session()->has(['auth_user', 'api_token'])) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Please log in.'], 401)
                : redirect()->route('authentication.login');
        }

        abort_unless($request->session()->get('auth_user.role') === $role, 403);

        return $next($request)->header('Cache-Control', 'private, no-store');
    }
}
