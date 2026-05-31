<?php

namespace Tests\Feature\Study;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Study\Application\Ports\FlashcardReaderInterface;
use App\Modules\Study\Infrastructure\Persistence\Models\StudyItemDocument;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Carbon\CarbonImmutable;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Test;
use Tests\CleanMongoDB;
use Tests\Feature\FeatureTestCase;
use Tests\Fixtures\Study\FlashcardFixture;

class GetNextStudyTaskBatchEndpointTest extends FeatureTestCase
{
    use CleanMongoDB;
    use FlashcardFixture;

    #[Test]
    public function should_return_next_task_batch_for_owned_active_study_session(): void
    {
        $user = User::factory()->create();
        $flashcardSetId = fake()->uuid();
        $flashcardId = fake()->uuid();
        $flashcardDTO = $this->getFlashcardDTO(
            id: $flashcardId,
            flashcardSetId: $flashcardSetId,
        );

        $this->mock(FlashcardReaderInterface::class, function (MockInterface $mock) use ($flashcardDTO, $flashcardSetId) {
            $mock->shouldReceive('getFlashcards')
                ->once()
                ->with($flashcardSetId)
                ->andReturn([$flashcardDTO]);

            $mock->shouldReceive('findFlashcard')
                ->once()
                ->with($flashcardDTO->id)
                ->andReturn($flashcardDTO);
        });

        $studySession = StudySession::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSetId,
            'finished_at' => null,
        ]);

        $this->actingAs($user);

        $response = $this->postJson("/api/study-sessions/{$studySession->id}/task-batch");

        $studyItem = StudyItemDocument::query()->firstOrFail();

        $response
            ->assertOk()
            ->assertJsonCount(1, 'tasks')
            ->assertJsonPath('tasks.0.taskType', 'flashcard')
            ->assertJsonPath('tasks.0.studyItemId', $studyItem->id);

        $this->assertSame(1, StudyItemDocument::query()->count());
        $this->assertSame($studySession->id, $studyItem->study_session_id);
        $this->assertSame($flashcardId, $studyItem->flashcard_id);
        $this->assertSame($user->id, $studyItem->user_id);
        $this->assertSame('flashcard', $studyItem->next_task_type->value);
    }

    #[Test]
    public function should_return_conflict_when_study_session_is_finished(): void
    {
        $user = User::factory()->create();

        $studySession = StudySession::factory()->create([
            'user_id' => $user->id,
            'finished_at' => CarbonImmutable::parse('2026-04-19 10:45:00'),
        ]);

        $this->actingAs($user);

        $response = $this->postJson("/api/study-sessions/{$studySession->id}/task-batch");

        $response->assertConflict();
    }
}
