<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guests_and_learner_sessions_are_routed_to_their_own_pages(): void
    {
        $this->get('/')->assertRedirect('/auth/login');
        $this->get('/activity/dashboard')->assertRedirect('/auth/login');
        $this->postJson('/activity/assessment/store')->assertUnauthorized();
        $this->withSession(['auth_user' => ['role' => 'learner'], 'api_token' => 'test']);
        $this->get('/')->assertRedirect('/activity/dashboard');
        $this->get('/performance/students')->assertForbidden();
    }

    public function test_unavailable_lessons_show_a_retry_page_and_keep_the_session(): void
    {
        Http::fake(['*/activity/periods' => Http::failedConnection()]);
        $this->withSession(['auth_user' => ['role' => 'learner'], 'api_token' => 'sample-token'])
            ->get('/activity/dashboard')->assertStatus(503)->assertSee('Try Again')
            ->assertDontSee('sample-token')->assertSessionHas('api_token');
    }

    public function test_an_expired_token_invalidates_the_local_session(): void
    {
        Http::fake(['*/activity/periods' => Http::response([], 401)]);
        $this->withSession(['auth_user' => ['role' => 'learner'], 'api_token' => 'expired'])
            ->get('/activity/dashboard')->assertRedirect('/auth/login')
            ->assertSessionMissing('api_token')->assertSessionMissing('auth_user');
    }
}
