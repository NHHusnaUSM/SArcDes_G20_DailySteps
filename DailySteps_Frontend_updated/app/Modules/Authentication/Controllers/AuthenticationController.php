<?php

namespace App\Modules\Authentication\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Client\ConnectionException;

class AuthenticationController extends Controller
{
    /**
     * Get the Node.js API base URL.
     */
    private function apiUrl()
    {
        return rtrim(config('services.dailysteps.api_url'), '/');
    }

    /**
     * Display the login page.
     */
    public function showLogin()
    {
        return view('authentication.login.index');
    }

    /**
     * Display the registration page with available teachers.
     */
    public function showRegister()
    {
        $teachers = [];

        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->get($this->apiUrl() . '/auth/teachers');

            if ($response->successful()) {
                $teachers = collect($response->json('data', []))
                    ->map(function ($teacher) {
                        return [
                            'id' => $teacher['user_id'],
                            'name' => $teacher['name'],
                            'email' => $teacher['email'],
                            'role' => 'teacher',
                        ];
                    })
                    ->values()
                    ->all();
            }
        } catch (ConnectionException $e) {
            return view('authentication.register.index', [
                'teachers' => [],
            ])->with(
                'error',
                'Unable to connect to the server. Please try again later.'
            );
        }

        return view('authentication.register.index', [
            'teachers' => $teachers,
        ]);
    }

    /**
     * Register a new teacher or learner through the Node.js API.
     */
    public function register(Request $request)
    {
        $disabilityOptions = [
            'Autism Spectrum Disorder (ASD)',
            'Visual Impairment',
            'Hearing Impairment',
            'Physical Disability',
            'Intellectual Disability',
            'Speech and Language Disability',
            'Multiple Disabilities',
            'Other',
            'Prefer not to disclose',
        ];

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:teacher,learner'],
        ];

        if ($request->role === 'learner') {
            $rules['assigned_teacher_id'] = [
                'required',
                'integer',
            ];

            $rules['disability_types'] = [
                'nullable',
                'array',
            ];

            $rules['disability_types.*'] = [
                'string',
                'in:' . implode(',', $disabilityOptions),
            ];
        }

        $validated = Validator::make(
            $request->all(),
            $rules
        )->validate();

        // Prepare registration data for the Node.js API.
        $payload = [
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => $validated['password'],
        ];

        // Learner registration requires teacher assignment
        // and disability information.
        if ($validated['role'] === 'learner') {
            $payload['teacher_id'] =
                (int) $validated['assigned_teacher_id'];

            $payload['disability_types'] =
                $validated['disability_types'] ?? [];
        }

        $endpoint = $validated['role'] === 'teacher'
            ? '/auth/register/teacher'
            : '/auth/register/learner';

        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->post($this->apiUrl() . $endpoint, $payload);

            if (!$response->successful()) {
                $errors = $response->json('errors');

                if (is_array($errors) && !empty($errors)) {
                    return back()
                        ->withErrors($errors)
                        ->withInput($request->except(
                            'password',
                            'password_confirmation'
                        ));
                }

                return back()
                    ->withErrors([
                        'email' => $response->json('message')
                            ?? 'Registration failed. Please try again.',
                    ])
                    ->withInput($request->except(
                        'password',
                        'password_confirmation'
                    ));
            }

            return redirect()
                ->route('authentication.login')
                ->with(
                    'success',
                    'Your account has been registered successfully. Please log in.'
                );

        } catch (ConnectionException $e) {
            return back()
                ->withErrors([
                    'email' => 'Unable to connect to the server. Please try again later.',
                ])
                ->withInput($request->except(
                    'password',
                    'password_confirmation'
                ));
        }
    }

    /**
     * Authenticate a user through the Node.js API.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        try {
            $response = Http::acceptJson()
                ->timeout(10)
                ->post($this->apiUrl() . '/auth/login', [
                    'email' => strtolower($validated['email']),
                    'password' => $validated['password'],
                ]);

            if (!$response->successful()) {
                return back()
                    ->withErrors([
                        'email' => $response->json('message')
                            ?? 'Invalid email address or password.',
                    ])
                    ->onlyInput('email');
            }

            $user = $response->json('data.user');
            $token = $response->json('data.token');

            if (!$user || !$token) {
                return back()
                    ->withErrors([
                        'email' => 'Unable to complete login. Please try again.',
                    ])
                    ->onlyInput('email');
            }

            // Regenerate the session after successful authentication.
            $request->session()->regenerate();

            // Map Node.js user_id to Laravel's existing id field.
            $sessionUser = [
                'id' => $user['user_id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];

            // Store the authenticated user and API token in the session.
            $request->session()->put('auth_user', $sessionUser);
            $request->session()->put('api_token', $token);

            // Redirect according to the user's role.
            if ($user['role'] === 'teacher') {
                return redirect()->route('performance.students');
            }

            return redirect()->route('activity.dashboard');

        } catch (ConnectionException $e) {
            return back()
                ->withErrors([
                    'email' => 'Unable to connect to the server. Please try again later.',
                ])
                ->onlyInput('email');
        }
    }

    /**
     * Log out the user and clear the session.
     */
    public function logout(Request $request)
    {
        $request->session()->forget([
            'auth_user',
            'api_token',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('authentication.login')
            ->with(
                'success',
                'You have logged out successfully.'
            );
    }
}
