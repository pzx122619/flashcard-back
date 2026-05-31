<?php

namespace Tests\Feature\Study;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Shared\Domain\ValueObjects\UserId;
use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Entities\Review;
use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\ReviewResult;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\CleanMongoDB;
use Tests\Feature\FeatureTestCase;

class AddStudyItemReviewEndpointTest extends FeatureTestCase
{
    use CleanMongoDB;

    #[Test]
    public function should_add_review_to_owned_study_item(): void
    {
        $user = User::factory()->create();
        $studySession = StudySession::factory()->create([
            'user_id' => $user->id,
        ]);

        $studyItemId = fake()->uuid();
        $studyItemRepository = app(StudyItemRepositoryInterface::class);
        $studyItemRepository->save(
            StudyItem::reconstitute(
                id: StudyItemId::fromString($studyItemId),
                studySessionId: $studySession->id,
                userId: UserId::fromString($user->id),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::FRONT_TO_BACK,
                studyLevel: StudyLevel::UNKNOWN,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:00:00'),
                reviews: [],
            )
        );

        CarbonImmutable::setTestNow('2026-04-19 12:05:00');

        try {
            $this->actingAs($user);

            $response = $this->postJson("/api/study-items/{$studyItemId}/reviews", [
                'result' => ReviewResult::CORRECT->value,
            ]);

            $response->assertNoContent();

            $savedStudyItem = $studyItemRepository->findById(StudyItemId::fromString($studyItemId));

            $this->assertNotNull($savedStudyItem);
            $this->assertCount(1, $savedStudyItem->getReviews());

            /** @var Review $review */
            $review = $savedStudyItem->getReviews()[0];
            $this->assertSame(TaskType::FLASHCARD, $review->getTaskType());
            $this->assertSame(ReviewResult::CORRECT, $review->getResult());
            $this->assertSame(AnswerDirection::FRONT_TO_BACK, $review->getAnswerDirection());
            $this->assertSame('2026-04-19 12:05:00', $review->getOccurredAt()->toDateTimeString());
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_return_not_found_for_study_item_owned_by_other_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $studySession = StudySession::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $studyItemId = fake()->uuid();
        app(StudyItemRepositoryInterface::class)->save(
            StudyItem::reconstitute(
                id: StudyItemId::fromString($studyItemId),
                studySessionId: $studySession->id,
                userId: UserId::fromString($otherUser->id),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::FRONT_TO_BACK,
                studyLevel: StudyLevel::UNKNOWN,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:00:00'),
                reviews: [],
            )
        );

        $this->actingAs($user);

        $response = $this->postJson("/api/study-items/{$studyItemId}/reviews", [
            'result' => ReviewResult::CORRECT->value,
        ]);

        $response->assertNotFound();
    }
}
