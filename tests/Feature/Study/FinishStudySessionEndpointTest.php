<?php

namespace Tests\Feature\Study;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class FinishStudySessionEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_finish_owned_active_study_session(): void
    {
        $user = User::factory()->create();
        $studySession = StudySession::factory()->create([
            'user_id' => $user->id,
            'finished_at' => null,
        ]);

        CarbonImmutable::setTestNow('2026-04-23 11:30:00');

        try {
            $this->actingAs($user);

            $response = $this->postJson("/api/study-sessions/{$studySession->id}/finish");

            $response->assertNoContent();

            $this->assertDatabaseHas('study_sessions', [
                'id' => $studySession->id,
                'finished_at' => '2026-04-23 11:30:00',
            ]);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_return_conflict_when_study_session_is_already_finished(): void
    {
        $user = User::factory()->create();
        $studySession = StudySession::factory()->create([
            'user_id' => $user->id,
            'finished_at' => CarbonImmutable::parse('2026-04-23 11:00:00'),
        ]);

        $this->actingAs($user);

        $response = $this->postJson("/api/study-sessions/{$studySession->id}/finish");

        $response
            ->assertConflict()
            ->assertJsonPath('message', 'Sesja nauki jest juz zakonczona');
    }

    #[Test]
    public function should_return_not_found_for_study_session_owned_by_other_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $studySession = StudySession::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->postJson("/api/study-sessions/{$studySession->id}/finish");

        $response->assertNotFound();
    }
}
