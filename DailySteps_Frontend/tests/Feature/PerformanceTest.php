<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class PerformanceTest extends TestCase
{
    private string $token;

    private array $learner;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.dailysteps.url' => 'http://reports.test']);
        Http::preventStrayRequests();
        $this->token = bin2hex(random_bytes(32));
        $this->learner = [
            'user_id' => (string) Str::uuid(),
            'name' => 'Sample learner',
            'email' => 'learner@example.test',
        ];
        $this->withSession([
            'api_token' => $this->token,
            'auth_user' => ['role' => 'teacher', 'name' => 'Sample teacher', 'user_id' => (string) Str::uuid()],
        ]);
    }

    public function test_the_student_link_preserves_the_uuid_and_the_token_stays_on_the_server(): void
    {
        $student = $this->learner + ['performance' => [
            'completed_objects' => 0, 'total_objects' => 25, 'assessment_attempts' => 0, 'average_score' => null,
        ]];
        Http::fake(['reports.test/performance/students' => Http::response(['data' => [$student]])]);

        $this->get('/performance/students')->assertOk()
            ->assertSee('/performance/students/'.$student['user_id'])
            ->assertSee('No score yet')->assertDontSee($this->token);
        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer '.$this->token));
    }

    public function test_a_new_learner_has_no_invented_attempts_or_completed_stages(): void
    {
        $report = [
            'student' => $this->learner,
            'total_questions' => 0, 'first_try_correct' => 0, 'first_try_percentage' => 0,
            'dayparts' => [], 'weakest_daypart' => null, 'objects' => [], 'steps' => [],
            'completed_objects' => 0, 'total_objects' => 25, 'completed_routines' => 0, 'total_routines' => 9,
            'scored_attempts' => 0, 'total_attempts' => 0, 'wrong_taps' => 0, 'total_points' => 0,
            'average_score' => null, 'average_duration' => null, 'total_duration' => 0,
            'assessment_history' => [], 'activity_history' => [],
        ];
        $id = $this->learner['user_id'];
        Http::fake(["reports.test/performance/report/{$id}" => Http::response(['data' => $report])]);

        $this->get("/performance/students/{$id}")->assertOk()->assertSee('Sample learner')
            ->assertSee('0/25')->assertSee('0 of 9')->assertSee('No time recorded')
            ->assertSee('No assessment records available yet.')->assertSee('No complete routines yet.');
    }

    public function test_the_report_separates_steps_objects_and_routines_and_shows_each_attempt(): void
    {
        $morning = [
            'id' => 'morning', 'label' => 'Morning', 'completed' => 0, 'total' => 3,
            'completed_objects' => 1, 'total_objects' => 8, 'completion_percentage' => 0,
            'average_score' => 67, 'assessment_attempts' => 1, 'wrong_taps' => 1,
        ];
        $object = [
            'period' => 'morning', 'routine_name' => 'Brush Your Teeth', 'object_name' => 'Toothbrush',
            'attempts' => 1, 'average_score' => 67, 'steps_with_mistakes' => 1, 'wrong_taps' => 1,
            'practice_step' => 1,
        ];
        $report = [
            'student' => $this->learner,
            'total_questions' => 3, 'first_try_correct' => 2, 'first_try_percentage' => 67,
            'dayparts' => [$morning], 'weakest_daypart' => $morning, 'objects' => [$object],
            'steps' => [['step' => 1, 'mistake_count' => 1, 'assessment_count' => 1]],
            'completed_objects' => 1, 'total_objects' => 25, 'completed_routines' => 0, 'total_routines' => 9,
            'scored_attempts' => 1, 'total_attempts' => 1, 'wrong_taps' => 1, 'total_points' => 0,
            'average_score' => 67, 'average_duration' => 20, 'total_duration' => 20,
            'assessment_history' => [$object + [
                'score' => 67, 'date' => '2026-12-01 10:10:00', 'first_try_correct' => 2,
                'total_questions' => 3, 'step_mistakes' => [1, 0, 0], 'duration_seconds' => 20,
            ]],
            'activity_history' => [],
        ];
        Http::fake(['reports.test/performance/report/*' => Http::response(['data' => $report])]);

        $this->get('/performance/students/'.$this->learner['user_id'])->assertOk()
            ->assertSee('1/25')->assertSee('0 of 9')->assertSee('2 of 3')->assertSee('67%')
            ->assertSee('Brush Your Teeth')->assertSee('Practise Toothbrush together')
            ->assertSee('Demonstrate step 1 again.')->assertSee('20 seconds total')
            ->assertSee('2026-12-01 10:10:00')->assertSee('Step 1 &middot; 1', false);
    }

    public function test_a_teacher_cannot_load_an_unassigned_student(): void
    {
        Http::fake(['reports.test/performance/report/*' => Http::response(['error' => ['code' => 'STUDENT_NOT_FOUND']], 404)]);

        $this->get('/performance/students/'.$this->learner['user_id'])->assertNotFound()
            ->assertDontSee($this->learner['email'])->assertDontSee($this->token);
    }

    public function test_the_learner_role_cannot_call_teacher_routes(): void
    {
        Http::fake();
        $this->withSession(['auth_user' => $this->learner + ['role' => 'learner']]);
        $this->get('/performance/students')->assertForbidden();
        $this->get('/performance/students/'.$this->learner['user_id'])->assertForbidden();
        Http::assertNothingSent();
    }
}
