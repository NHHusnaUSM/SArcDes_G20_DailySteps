<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.dailysteps.url' => 'http://lessons.test']);
        Http::preventStrayRequests();
        $this->token = bin2hex(random_bytes(32));
        $this->withSession([
            'api_token' => $this->token,
            'auth_user' => ['user_id' => (string) Str::uuid(), 'name' => 'Test learner', 'role' => 'learner'],
        ]);
    }

    public function test_each_object_has_a_tutorial_and_the_assessment_links_to_the_next_object(): void
    {
        $objects = [
            [
                'id' => 101,
                'name' => 'Toothbrush',
                'description' => 'For brushing.',
                'animation' => 'assets/lottie/objects/morning/toothbrush.json',
                'audio' => 'assets/audio/routines/morning/1-brush-your-teeth/objects/101.mp3',
            ],
            [
                'id' => 102,
                'name' => 'Toothpaste',
                'description' => 'For cleaning teeth.',
                'animation' => 'assets/lottie/objects/morning/toothpaste.json',
                'audio' => 'assets/audio/routines/morning/1-brush-your-teeth/objects/102.mp3',
            ],
        ];
        $lesson = $objects[0] + [
            'period' => 'morning',
            'routineId' => 1,
            'routineName' => 'Brush Your Teeth',
            'nextObjectId' => 102,
            'nextObjectName' => 'Toothpaste',
            'steps' => array_map(fn ($index) => [
                'id' => 'abcde'.$index,
                'instruction' => "Action $index",
                'animation' => "assets/lottie/objects/morning/brushing_step$index.json",
                'audio' => "assets/audio/routines/morning/1-brush-your-teeth/steps/101_step$index.mp3",
            ], [1, 2, 3]),
        ];
        Http::fake([
            'lessons.test/activity/routines/1' => Http::response(['data' => [
                'name' => 'Brush Your Teeth', 'period' => 'morning', 'objects' => $objects,
            ]]),
            'lessons.test/activity/objects/101' => Http::response(['data' => $lesson]),
        ]);

        $this->get('/activity/objects/1')->assertOk()
            ->assertSee('/activity/object-usage/101')->assertSee('/activity/object-usage/102')
            ->assertDontSee('assets/assets/')->assertDontSee($this->token);
        $this->get('/activity/object-usage/101')->assertOk()
            ->assertSee('Action 3')->assertSee('/activity/assessment/101');
        $this->get('/activity/assessment/101')->assertOk()
            ->assertSee('data-picture-id="abcde1"', false)->assertSee('/activity/object-usage/102')
            ->assertDontSee('lessons.test')->assertDontSee($this->token);
    }

    public function test_assessment_sends_only_the_attempt_and_records_incorrect_taps_in_order(): void
    {
        $attempt = $this->attempt();
        Http::fake([
            'lessons.test/performance/result' => Http::response(['success' => true, 'result' => ['score' => 67]], 201),
        ]);

        $this->postJson('/activity/assessment/store', $attempt + ['score' => 100])->assertUnprocessable();
        $this->postJson('/activity/assessment/store', $attempt + ['student_id' => 'someone'])->assertUnprocessable();
        $this->postJson('/activity/assessment/store', ['taps' => []] + $attempt)->assertUnprocessable();
        Http::assertNothingSent();

        $this->postJson('/activity/assessment/store', $attempt)
            ->assertCreated()->assertJsonPath('result.score', 67)->assertDontSee($this->token);
        Http::assertSent(fn (Request $request) => $request->method() === 'POST'
            && $request->hasHeader('Authorization', 'Bearer '.$this->token)
            && $request->data() == $attempt);
    }

    public function test_invalid_daypart_and_non_numeric_ids_do_not_contact_the_api(): void
    {
        Http::fake();
        $this->get('/activity/routines/midnight')->assertNotFound();
        $this->get('/activity/objects/not-an-id')->assertNotFound();
        $this->get('/activity/assessment/not-an-id')->assertNotFound();
        Http::assertNothingSent();
    }

    public function test_expired_api_session_redirects_to_login_and_removes_the_bearer_token(): void
    {
        Http::fake(['lessons.test/activity/periods' => Http::response(['error' => ['code' => 'SESSION_EXPIRED']], 401)]);
        $this->get('/activity/dashboard')->assertRedirectToRoute('authentication.login')
            ->assertSessionMissing(['api_token', 'auth_user']);
    }

    public function test_teachers_cannot_start_or_submit_a_learner_assessment(): void
    {
        Http::fake();
        $this->withSession(['auth_user' => ['role' => 'teacher']]);
        $this->get('/activity/assessment/101')->assertForbidden();
        $this->postJson('/activity/assessment/store', $this->attempt())->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_an_offline_save_returns_a_failure_and_keeps_the_session_for_retry(): void
    {
        Http::fake(['lessons.test/performance/result' => Http::failedConnection()]);
        $this->postJson('/activity/assessment/store', $this->attempt())
            ->assertStatus(503)->assertJsonMissing(['success' => true])
            ->assertSessionHas('api_token', $this->token);
    }

    private function attempt(): array
    {
        return [
            'attemptId' => (string) Str::uuid(),
            'routineId' => 1,
            'objectId' => 101,
            'durationSeconds' => 7,
            'taps' => ['abcde2', 'abcde1', 'abcde2', 'abcde3'],
        ];
    }
}
