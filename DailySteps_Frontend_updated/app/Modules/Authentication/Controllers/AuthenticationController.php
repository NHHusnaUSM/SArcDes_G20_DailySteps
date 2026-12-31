<?php

namespace App\Modules\Authentication\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthenticationController extends Controller
{
    private function getUsers()
    {
        $path = storage_path('app/dummy/users.json');

        if (!file_exists($path)) {
            return [];
        }

        $data = json_decode(file_get_contents($path), true);

        return $data['users'] ?? [];
    }

    private function saveUsers(array $users)
    {
        $path = storage_path('app/dummy/users.json');

        $directory = dirname($path);

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $data = [
            'users' => array_values($users)
        ];

        file_put_contents(
            $path,
            json_encode(
                $data,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            ),
            LOCK_EX
        );
    }

    public function showLogin()
    {
        return view('authentication.login.index');
    }

    public function showRegister()
    {
        $teachers = array_filter(
            $this->getUsers(),
            fn ($user) => ($user['role'] ?? '') === 'teacher'
        );

        return view('authentication.register.index', [
            'teachers' => array_values($teachers)
        ]);
    }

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
            'Prefer not to disclose'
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
                'integer'
            ];

            $rules['disability_types'] = [
                'nullable',
                'array'
            ];

            $rules['disability_types.*'] = [
                'string',
                'in:' . implode(',', $disabilityOptions)
            ];
        }

        $validator = Validator::make(
            $request->all(),
            $rules
        );

        $validator->after(function ($validator) use ($request) {

            $users = $this->getUsers();

            $emailExists = collect($users)->contains(
                fn ($user) =>
                    strtolower($user['email']) === strtolower($request->email)
            );

            if ($emailExists) {
                $validator->errors()->add(
                    'email',
                    'This email address is already registered.'
                );
            }

            if ($request->role === 'learner') {

                $teacherExists = collect($users)->contains(
                    fn ($user) =>
                        (int) $user['id'] === (int) $request->assigned_teacher_id
                        && ($user['role'] ?? '') === 'teacher'
                );

                if (!$teacherExists) {
                    $validator->errors()->add(
                        'assigned_teacher_id',
                        'Please select a valid teacher.'
                    );
                }
            }
        });

        $validated = $validator->validate();

        $users = $this->getUsers();

        $nextId = empty($users)
            ? 1
            : max(array_column($users, 'id')) + 1;

        $newUser = [
            'id' => $nextId,
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'created_at' => now()->toDateString()
        ];

        if ($validated['role'] === 'learner') {

            $newUser['assigned_teacher_id'] =
                (int) $validated['assigned_teacher_id'];

            $newUser['disability_types'] =
                $validated['disability_types'] ?? [];
        }

        $users[] = $newUser;

        $this->saveUsers($users);

        return redirect()
            ->route('authentication.login')
            ->with(
                'success',
                'Your account has been registered successfully. Please log in.'
            );
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string']
        ]);

        $users = $this->getUsers();

        $user = collect($users)->first(
            fn ($user) =>
                strtolower($user['email']) === strtolower($validated['email'])
        );

        if (
            !$user ||
            !Hash::check($validated['password'], $user['password'])
        ) {
            return back()
                ->withErrors([
                    'email' => 'Invalid email address or password.'
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $sessionUser = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        if (($user['role'] ?? '') === 'learner') {

            $sessionUser['assigned_teacher_id'] =
                $user['assigned_teacher_id'] ?? null;

            $sessionUser['disability_types'] =
                $user['disability_types'] ?? [];
        }

        $request->session()->put('auth_user', $sessionUser);

        if ($user['role'] === 'teacher') {
            return redirect()->route('performance.students');
        }

        return redirect()->route('activity.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('auth_user');

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('authentication.login')
            ->with('success', 'You have logged out successfully.');
    }
}
