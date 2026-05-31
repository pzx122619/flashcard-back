<?php

namespace Tests\Integration\Study;

use App\Modules\Shared\Domain\ValueObjects\UserId;
use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\ReviewResult;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\Repositories\StudyItemRepositoryInterface;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use App\Modules\Study\Infrastructure\Persistence\Models\StudyItemDocument;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\Test;
use Tests\CleanMongoDB;
use Tests\TestCase;

class StudyItemRepositoryTest extends TestCase
{
    use CleanMongoDB;

    #[Test]
    public function should_save_and_find_study_item_by_id(): void
    {
        $createdAt = '2026-04-19 12:00:00';
        $studyItemId = fake()->uuid();
        $studySessionId = fake()->uuid();
        $userId = fake()->uuid();
        $flashcardId = fake()->uuid();

        CarbonImmutable::setTestNow($createdAt);

        try {
            $repository = app(StudyItemRepositoryInterface::class);

            $studyItem = StudyItem::create(
                id: StudyItemId::fromString($studyItemId),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: $flashcardId,
            );

            $savedStudyItem = $repository->save($studyItem);
            $loadedStudyItem = $repository->findById($savedStudyItem->getId());

            $this->assertNotNull($loadedStudyItem);
            $this->assertSame($savedStudyItem->getId()->getValue(), $loadedStudyItem->getId()->getValue());
            $this->assertSame($studySessionId, $loadedStudyItem->getStudySessionId());
            $this->assertSame($flashcardId, $loadedStudyItem->getFlashcardId());
            $this->assertTrue($loadedStudyItem->getUserId()->equals(UserId::fromString($userId)));
            $this->assertSame(AnswerDirection::FRONT_TO_BACK, $loadedStudyItem->getNextAnswerDirection());
            $this->assertSame(StudyLevel::UNKNOWN, $loadedStudyItem->getStudyLevel());
            $this->assertSame(TaskType::FLASHCARD, $loadedStudyItem->getNextTaskType());
            $this->assertSame($createdAt, $loadedStudyItem->getNextReviewAt()->toDateTimeString());
            $this->assertCount(0, $loadedStudyItem->getReviews());
            $this->assertSame(1, StudyItemDocument::query()->count());
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_update_existing_study_item_and_find_it_by_session_and_flashcard(): void
    {
        $createdAt = '2026-04-19 12:00:00';
        $reviewedAt = '2026-04-19 12:05:00';
        $studyItemId = fake()->uuid();
        $studySessionId = fake()->uuid();
        $userId = fake()->uuid();
        $flashcardId = fake()->uuid();

        CarbonImmutable::setTestNow($createdAt);

        try {
            $repository = app(StudyItemRepositoryInterface::class);

            $studyItem = StudyItem::create(
                id: StudyItemId::fromString($studyItemId),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: $flashcardId,
            );

            $repository->save($studyItem);

            CarbonImmutable::setTestNow($reviewedAt);

            $studyItem->applyReview(
                result: ReviewResult::CORRECT,
            );

            $repository->save($studyItem);

            $loadedStudyItem = $repository->findByStudySessionIdAndFlashcardId(
                studySessionId: $studySessionId,
                flashcardId: $flashcardId,
            );

            $this->assertNotNull($loadedStudyItem);
            $this->assertCount(1, $loadedStudyItem->getReviews());
            $this->assertSame(TaskType::FLASHCARD, $loadedStudyItem->getReviews()[0]->getTaskType());
            $this->assertSame(ReviewResult::CORRECT, $loadedStudyItem->getReviews()[0]->getResult());
            $this->assertSame($reviewedAt, $loadedStudyItem->getReviews()[0]->getOccurredAt()->toDateTimeString());
            $this->assertSame(AnswerDirection::FRONT_TO_BACK, $loadedStudyItem->getReviews()[0]->getAnswerDirection());
            $this->assertSame(1, StudyItemDocument::query()->count());
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_get_flashcard_ids_by_study_session_id(): void
    {
        $studySessionId = fake()->uuid();
        $userId = fake()->uuid();
        $firstFlashcardId = fake()->uuid();
        $secondFlashcardId = fake()->uuid();

        CarbonImmutable::setTestNow('2026-04-19 12:00:00');

        try {
            $repository = app(StudyItemRepositoryInterface::class);

            $studyItem = StudyItem::create(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: $firstFlashcardId,
            );
            $repository->save($studyItem);

            CarbonImmutable::setTestNow('2026-04-19 12:05:00');

            $secondStudyItem = StudyItem::create(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: $secondFlashcardId,
            );
            $repository->save($secondStudyItem);

            $loadedFlashcardIds = $repository->getFlashcardIdsByStudySessionId($studySessionId);

            $this->assertSame([$firstFlashcardId, $secondFlashcardId], $loadedFlashcardIds);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_count_study_items_by_level_for_study_session(): void
    {
        $studySessionId = fake()->uuid();
        $otherStudySessionId = fake()->uuid();
        $userId = fake()->uuid();

        CarbonImmutable::setTestNow('2026-04-19 12:00:00');

        try {
            $repository = app(StudyItemRepositoryInterface::class);

            $masteredStudyItem = StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::FRONT_TO_BACK,
                studyLevel: StudyLevel::LEARNED,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:00:00'),
                reviews: [],
            );
            $repository->save($masteredStudyItem);

            $learningStudyItem = StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::BACK_TO_FRONT,
                studyLevel: StudyLevel::RECOGNIZED,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:05:00'),
                reviews: [],
            );
            $repository->save($learningStudyItem);

            $otherSessionMasteredStudyItem = StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $otherStudySessionId,
                userId: UserId::fromString($userId),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::BACK_TO_FRONT,
                studyLevel: StudyLevel::LEARNED,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:10:00'),
                reviews: [],
            );
            $repository->save($otherSessionMasteredStudyItem);

            $learnedCount = $repository->countLevelBySession(
                studySessionId: $studySessionId,
                studyLevel: StudyLevel::LEARNED,
            );

            $this->assertSame(1, $learnedCount);
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

    #[Test]
    public function should_get_study_items_by_level_for_study_session_with_limit(): void
    {
        $studySessionId = fake()->uuid();
        $otherStudySessionId = fake()->uuid();
        $userId = fake()->uuid();

        CarbonImmutable::setTestNow('2026-04-19 12:00:00');

        try {
            $repository = app(StudyItemRepositoryInterface::class);

            $firstStudyItem = StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::BACK_TO_FRONT,
                studyLevel: StudyLevel::UNKNOWN,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:00:00'),
                reviews: [],
            );
            $repository->save($firstStudyItem);

            CarbonImmutable::setTestNow('2026-04-19 12:05:00');

            $secondStudyItem = StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::BACK_TO_FRONT,
                studyLevel: StudyLevel::UNKNOWN,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:05:00'),
                reviews: [],
            );
            $repository->save($secondStudyItem);

            CarbonImmutable::setTestNow('2026-04-19 12:10:00');

            $thirdStudyItem = StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $studySessionId,
                userId: UserId::fromString($userId),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::BACK_TO_FRONT,
                studyLevel: StudyLevel::RECOGNIZED,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:10:00'),
                reviews: [],
            );
            $repository->save($thirdStudyItem);

            $fourthStudyItem = StudyItem::reconstitute(
                id: StudyItemId::fromString(fake()->uuid()),
                studySessionId: $otherStudySessionId,
                userId: UserId::fromString($userId),
                flashcardId: fake()->uuid(),
                nextAnswerDirection: AnswerDirection::BACK_TO_FRONT,
                studyLevel: StudyLevel::UNKNOWN,
                nextTaskType: TaskType::FLASHCARD,
                nextReviewAt: CarbonImmutable::parse('2026-04-19 12:15:00'),
                reviews: [],
            );
            $repository->save($fourthStudyItem);

            $loadedStudyItems = $repository->getNextByLevel(
                studySessionId: $studySessionId,
                studyLevel: StudyLevel::UNKNOWN,
                limit: 2,
            );

            $this->assertCount(2, $loadedStudyItems);
            $this->assertSame($firstStudyItem->getId()->getValue(), $loadedStudyItems[0]->getId()->getValue());
            $this->assertSame($secondStudyItem->getId()->getValue(), $loadedStudyItems[1]->getId()->getValue());
            $this->assertSame($studySessionId, $loadedStudyItems[0]->getStudySessionId());
            $this->assertSame($studySessionId, $loadedStudyItems[1]->getStudySessionId());
            $this->assertSame(StudyLevel::UNKNOWN, $loadedStudyItems[0]->getStudyLevel());
            $this->assertSame(StudyLevel::UNKNOWN, $loadedStudyItems[1]->getStudyLevel());
        } finally {
            CarbonImmutable::setTestNow();
        }
    }

}
