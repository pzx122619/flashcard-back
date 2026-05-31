<?php

namespace Tests\Feature\Study;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class StartStudySessionEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_create_study_session_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        CarbonImmutable::setTestNow('2026-04-19 10:15:00');

        try {
            $this->actingAs($user);

            $flashcardSetId = fake()->uuid();

            $response = $this->postJson('/api/study-sessions/start', [
                'flashcardSetId' => $flashcardSetId,
            ]);

            $studySession = StudySession::query()->firstOrFail();

            $response
                ->assertCreated()
                ->assertExactJson([
                    'id' => $studySession->id,
                ]);

            $this->assertDatabaseHas('study_sessions', [
                'id' => $studySession->id,
                'user_id' => $user->id,
                'flashcard_set_id' => $flashcardSetId,
                'started_at' => '2026-04-19 10:15:00',
                'finished_at' => null,
            ]);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_return_existing_active_study_session_for_same_flashcard_set(): void
    {
        $user = User::factory()->create();
        $flashcardSetId = fake()->uuid();

        CarbonImmutable::setTestNow('2026-04-19 10:15:00');

        try {
            $this->actingAs($user);

            $firstResponse = $this->postJson('/api/study-sessions/start', [
                'flashcardSetId' => $flashcardSetId,
            ]);

            $secondResponse = $this->postJson('/api/study-sessions/start', [
                'flashcardSetId' => $flashcardSetId,
            ]);

            $studySession = StudySession::query()->firstOrFail();

            $firstResponse
                ->assertCreated()
                ->assertExactJson([
                    'id' => $studySession->id,
                ]);

            $secondResponse
                ->assertCreated()
                ->assertExactJson([
                    'id' => $studySession->id,
                ]);

            $this->assertDatabaseCount('study_sessions', 1);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_create_new_study_session_when_existing_one_is_finished(): void
    {
        $user = User::factory()->create();
        $flashcardSetId = fake()->uuid();

        StudySession::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSetId,
            'finished_at' => CarbonImmutable::parse('2026-04-19 10:45:00'),
        ]);

        CarbonImmutable::setTestNow('2026-04-19 11:00:00');

        try {
            $this->actingAs($user);

            $response = $this->postJson('/api/study-sessions/start', [
                'flashcardSetId' => $flashcardSetId,
            ]);

            $response
                ->assertCreated()
                ->assertExactJson([
                    'id' => StudySession::query()
                        ->where('user_id', $user->id)
                        ->where('flashcard_set_id', $flashcardSetId)
                        ->whereNull('finished_at')
                        ->firstOrFail()
                        ->id,
                ]);

            $this->assertDatabaseCount('study_sessions', 2);
            $this->assertDatabaseHas('study_sessions', [
                'user_id' => $user->id,
                'flashcard_set_id' => $flashcardSetId,
                'started_at' => '2026-04-19 11:00:00',
                'finished_at' => null,
            ]);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_return_validation_error_when_flashcard_set_id_is_invalid(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->postJson('/api/study-sessions/start', [
            'flashcardSetId' => 'invalid-id',
        ]);

        $response->assertUnprocessable();

        $this->assertDatabaseCount('study_sessions', 0);
    }
}
