<?php

namespace Tests\Feature\Study;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Shared\Domain\ValueObjects\UserId;
use App\Modules\Study\Application\Ports\FlashcardReaderInterface;
use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Carbon\CarbonImmutable;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Test;
use Tests\CleanMongoDB;
use Tests\Feature\FeatureTestCase;
use Tests\Fixtures\Study\FlashcardFixture;

class GetStudySessionEndpointTest extends FeatureTestCase
{
    use CleanMongoDB;
    use FlashcardFixture;

    #[Test]
    public function should_return_owned_study_session_details(): void
    {
        $user = User::factory()->create();

        $flashcardSetId = fake()->uuid();
        $flashcardsCount = fake()->randomNumber();
        $learnedFlashcardsCount = 2;
        $this->mock(FlashcardReaderInterface::class, function (MockInterface $mock) use ($flashcardSetId, $flashcardsCount) {
            $mock->shouldReceive('findFlashcardSet')->andReturn($this->getFlashcardSetDTO($flashcardSetId));
            $mock->shouldReceive('countFlashcards')->andReturn($flashcardsCount);
        });

        $studySession = StudySession::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSetId,
            'started_at' => CarbonImmutable::parse('2026-04-19 10:15:00'),
            'finished_at' => null,
        ]);

        $studyItemRepository = app(StudyItemRepositoryInterface::class);
        $studyItemRepository->save(
            StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySession->id,
                userId: UserId::fromString($user->id),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::FRONT_TO_BACK,
                studyLevel: StudyLevel::LEARNED,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:00:00'),
                reviews: [],
            )
        );
        $studyItemRepository->save(
            StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySession->id,
                userId: UserId::fromString($user->id),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::FRONT_TO_BACK,
                studyLevel: StudyLevel::LEARNED,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:05:00'),
                reviews: [],
            )
        );
        $studyItemRepository->save(
            StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySession->id,
                userId: UserId::fromString($user->id),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::FRONT_TO_BACK,
                studyLevel: StudyLevel::UNDERSTOOD,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:10:00'),
                reviews: [],
            )
        );

        $this->actingAs($user);

        $response = $this->getJson("/api/study-sessions/$studySession->id");

        $response
            ->assertOk()
            ->assertJsonPath('id', $studySession->id)
            ->assertJsonPath('startedAt', '2026-04-19 10:15:00')
            ->assertJsonPath('finishedAt', null)
            ->assertJsonPath('flashcardSet.id', $flashcardSetId)
            ->assertJsonPath('flashcardSet.flashcardsCount', $flashcardsCount)
            ->assertJsonPath('learnedFlashcardsCount', $learnedFlashcardsCount);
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

        $response = $this->getJson("/api/study-sessions/$studySession->id");

        $response
            ->assertConflict()
            ->assertJsonPath('message', 'Nie mozna pobrac zakonczonej sesji nauki');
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

        $response = $this->getJson("/api/study-sessions/$studySession->id");

        $response->assertNotFound();
    }
}
