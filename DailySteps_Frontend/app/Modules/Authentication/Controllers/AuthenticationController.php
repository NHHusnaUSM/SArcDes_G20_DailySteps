<?php

namespace App\Modules\Authentication\Controllers;

use App\Http\Controllers\Controller;
use App\Services\DailyStepsApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthenticationController extends Controller
{
    // All choices must fit the shared 120-character column, even when every box is ticked.
    private const DISABILITIES = [
        'Autism Spectrum Disorder (ASD)' => 'ASD',
        'Visual Impairment' => 'Visual',
        'Hearing Impairment' => 'Hearing',
        'Physical Disability' => 'Physical',
        'Intellectual Disability' => 'Intellectual',
        'Speech and Language Disability' => 'Speech and language',
        'Multiple Disabilities' => 'Multiple',
        'Other' => 'Other',
        'Prefer not to disclose' => 'Prefer not to disclose',
    ];

    public function __construct(private DailyStepsApi $api) {}

    public function showLogin(): View|RedirectResponse
    {
        if (session()->has(['auth_user', 'api_token'])) {
            return redirect('/');
        }

        return view('authentication.login.index');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (session()->has(['auth_user', 'api_token'])) {
            return redirect('/');
        }

        $response = $this->api->get('/auth/teachers');
        $teachers = $response->ok() ? $response->json('data') : null;

        return view('authentication.register.index', [
            'teachers' => is_array($teachers) ? $teachers : [],
            'teacherListUnavailable' => ! is_array($teachers),
            'disabilityOptions' => array_keys(self::DISABILITIES),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        if ($request->session()->has(['auth_user', 'api_token'])) {
            return redirect('/');
        }

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:254'],
            'password' => ['required', 'string', 'min:12', 'max:128', 'confirmed'],
            'role' => ['required', 'string', 'in:teacher,learner'],
            'classroom' => ['exclude_unless:role,teacher', 'required', 'string', 'max:100'],
            'invitation_code' => ['exclude_unless:role,teacher', 'required', 'string', 'max:256'],
            'assigned_teacher_id' => ['exclude_unless:role,learner', 'required', 'uuid'],
            'disability_types' => ['exclude_unless:role,learner', 'nullable', 'array'],
            'disability_types.*' => ['string', 'distinct', Rule::in(array_keys(self::DISABILITIES))],
        ], [
            'assigned_teacher_id.required' => 'Choose your teacher from the list.',
            'assigned_teacher_id.uuid' => 'Choose a teacher from the list.',
            'invitation_code.required' => 'Enter your teacher invitation code.',
        ]);

        $input = $request->only(['role', 'name', 'email', 'classroom', 'assigned_teacher_id', 'disability_types']);
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput($input);
        }

        $fields = $validator->validated();
        $selections = $fields['disability_types'] ?? [];
        unset($fields['disability_types']);
        if ($selections) {
            $labels = implode(', ', $selections);
            if (mb_strlen($labels) > 120) {
                $labels = implode(', ', array_map(fn ($label) => self::DISABILITIES[$label], $selections));
            }
            $fields['type_of_disability'] = $labels;
        }

        $response = $this->api->post('/auth/register', $fields);
        if (! $response->created()) {
            $errors = match ($response->json('error.code')) {
                'EMAIL_IN_USE' => ['email' => 'This email address is already registered.'],
                'INVALID_EMAIL' => ['email' => 'Enter a valid email address.'],
                'INVALID_TEACHER' => ['assigned_teacher_id' => 'This teacher is unavailable. Please choose another teacher.'],
                'INVALID_INVITATION' => ['invitation_code' => 'Ask your coordinator for a valid teacher invitation code.'],
                'INVALID_PASSWORD' => ['password' => 'Use a password of 12 to 128 characters.'],
                'INVALID_DISABILITY' => ['disability_types' => 'Please check your disability selections.'],
                default => ['registration' => 'Registration is unavailable. Please try again later.'],
            };

            return back()->withErrors($errors)->withInput($input);
        }

        return redirect()->route('authentication.login')
            ->with('success', 'Your account has been registered successfully. Please log in.');
    }

    public function login(Request $request): RedirectResponse
    {
        if ($request->session()->has(['auth_user', 'api_token'])) {
            return redirect('/');
        }

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:254'],
            'password' => ['required', 'string', 'min:12', 'max:128'],
        ]);
        $response = $this->api->post('/auth/login', $credentials);
        $user = $response->json();
        if (! $response->ok() || ! is_array($user) || ! Str::isUuid($user['user_id'] ?? '')
            || ! in_array($user['role'] ?? null, ['teacher', 'learner'], true)
            || ! is_string($user['name'] ?? null) || ! is_string($user['email'] ?? null)
            || ! is_string($user['token'] ?? null) || ! preg_match('/^[a-f0-9]{64}$/i', $user['token'])) {
            $message = in_array($response->status(), [400, 401], true)
                ? 'Invalid email address or password.'
                : 'Login is unavailable. Please try again later.';

            return back()->withErrors(['email' => $message])->onlyInput('email');
        }

        $request->session()->regenerate(true);
        $request->session()->put('api_token', $user['token']);
        $request->session()->put('auth_user', [
            'id' => $user['user_id'],
            'user_id' => $user['user_id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'classroom' => $user['classroom'] ?? null,
        ]);

        return redirect()->route($user['role'] === 'teacher' ? 'performance.students' : 'activity.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $message = 'You have logged out successfully.';
        try {
            if ($request->session()->has('api_token')) {
                $response = $this->api->post('/auth/logout');
                if (! in_array($response->status(), [204, 401], true)) {
                    $message = 'You are signed out on this device. The server could not confirm logout.';
                }
            }
        } catch (ConnectionException) {
            $message = 'You are signed out on this device. The server could not confirm logout.';
        } finally {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('authentication.login')->with('success', $message);
    }
}
