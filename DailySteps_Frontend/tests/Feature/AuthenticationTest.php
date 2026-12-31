<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['services.dailysteps.url' => 'http://api.test']);
        Http::preventStrayRequests();
    }

    public function test_teacher_dropdown_and_learner_selections_are_forwarded_to_the_api(): void
    {
        $teacher = ['user_id' => (string) Str::uuid(), 'name' => 'Teacher One', 'classroom' => 'Room 2'];
        Http::fake([
            'api.test/auth/teachers' => Http::response(['data' => [$teacher]]),
            'api.test/auth/register' => Http::response(['role' => 'learner'], 201),
        ]);
        $this->get('/auth/register')->assertOk()->assertSee('Teacher One (Room 2)')->assertSee($teacher['user_id']);

        $password = Str::random(24);
        $this->post('/auth/register', [
            'role' => 'learner',
            'name' => 'New learner',
            'email' => 'learner@example.test',
            'password' => $password,
            'password_confirmation' => $password,
            'assigned_teacher_id' => $teacher['user_id'],
            'disability_types' => ['Visual Impairment', 'Hearing Impairment'],
            'classroom' => 'Ignored',
        ])->assertRedirectToRoute('authentication.login')->assertSessionHas('success');

        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && $request['assigned_teacher_id'] === $teacher['user_id']
            && $request['type_of_disability'] === 'Visual Impairment, Hearing Impairment'
            && ! isset($request['classroom']) && ! isset($request['password_confirmation']));
    }

    public function test_invitation_error_preserves_the_form_without_flashing_secrets(): void
    {
        Http::fake(['api.test/auth/register' => Http::response(['error' => ['code' => 'INVALID_INVITATION']], 403)]);
        $password = Str::random(24);
        $this->from('/auth/register')->post('/auth/register', [
            'role' => 'teacher',
            'name' => 'New teacher',
            'classroom' => 'Room 3',
            'email' => 'teacher@example.test',
            'invitation_code' => Str::random(20),
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirect('/auth/register')->assertSessionHasErrors('invitation_code')
            ->assertSessionHasInput('role', 'teacher')
            ->assertSessionMissingInput(['invitation_code', 'password', 'password_confirmation']);
    }

    public function test_invalid_login_stays_signed_out_and_keeps_only_the_email(): void
    {
        Http::fake(['api.test/auth/login' => Http::response(['error' => ['code' => 'INVALID_CREDENTIALS']], 401)]);
        $this->from('/auth/login')->post('/auth/login', [
            'email' => 'learner@example.test', 'password' => Str::random(20),
        ])->assertRedirect('/auth/login')->assertSessionHasErrors('email')
            ->assertSessionHasInput('email', 'learner@example.test')
            ->assertSessionMissingInput('password')->assertSessionMissing(['api_token', 'auth_user']);
    }

    public function test_learner_login_preserves_uuid_and_sends_bearer_only_on_logout(): void
    {
        $id = (string) Str::uuid();
        $token = bin2hex(random_bytes(32));
        Http::fake([
            'api.test/auth/login' => Http::response([
                'role' => 'learner', 'user_id' => $id, 'name' => 'Demo',
                'email' => 'learner@example.test', 'token' => $token,
            ]),
            'api.test/auth/logout' => Http::response(null, 204),
        ]);

        $this->post('/auth/login', [
            'email' => 'learner@example.test', 'password' => Str::random(20),
        ])->assertRedirectToRoute('activity.dashboard')->assertSessionHas('auth_user.user_id', $id)
            ->assertSessionHas('api_token', $token)->assertSessionMissing('auth_user.token')->assertDontSee($token);
        $this->post('/auth/logout')->assertRedirectToRoute('authentication.login')
            ->assertSessionMissing(['api_token', 'auth_user']);
        Http::assertSent(fn (Request $request) => $request->url() === 'http://api.test/auth/logout'
            && $request->hasHeader('Authorization', 'Bearer '.$token));
    }

    public function test_teacher_login_redirects_to_the_assigned_student_list(): void
    {
        Http::fake(['api.test/auth/login' => Http::response([
            'role' => 'teacher', 'user_id' => (string) Str::uuid(), 'name' => 'Teacher',
            'email' => 'teacher@example.test', 'token' => bin2hex(random_bytes(32)),
        ])]);

        $this->post('/auth/login', [
            'email' => 'teacher@example.test', 'password' => Str::random(20),
        ])->assertRedirectToRoute('performance.students')->assertSessionHas('auth_user.role', 'teacher');
    }

    public function test_logout_clears_the_local_session_when_the_api_is_offline(): void
    {
        Http::fake(['api.test/auth/logout' => Http::failedConnection()]);
        $this->withSession(['auth_user' => ['role' => 'teacher'], 'api_token' => bin2hex(random_bytes(32))])
            ->post('/auth/logout')->assertRedirectToRoute('authentication.login')
            ->assertSessionMissing(['auth_user', 'api_token']);
    }
}
