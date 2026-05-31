<?php

namespace App\Modules\Study\Domain\Aggregates;

use App\Modules\Shared\Domain\ValueObjects\UserId;
use App\Modules\Study\Domain\Calculators\StudyProgressCalculator;
use App\Modules\Study\Domain\Entities\Review;
use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\ReviewResult;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use Carbon\CarbonImmutable;

class StudyItem
{
    private StudyItemId $id;
    private string $studySessionId;
    private UserId $userId;
    private string $flashcardId;

    private AnswerDirection $nextAnswerDirection;
    private StudyLevel $studyLevel;
    private TaskType $nextTaskType;
    private CarbonImmutable $nextReviewAt;

    /** @var Review[] */
    private array $reviews = [];

    private function __construct()
    {
    }

    public static function create(
        StudyItemId $id,
        string $studySessionId,
        UserId $userId,
        string $flashcardId,
    ): self {
        $studyItem = new self();

        $studyItem->id = $id;
        $studyItem->studySessionId = $studySessionId;
        $studyItem->userId = $userId;
        $studyItem->flashcardId = $flashcardId;

        $studyItem->nextAnswerDirection = AnswerDirection::FRONT_TO_BACK;
        $studyItem->studyLevel = StudyLevel::UNKNOWN;
        $studyItem->nextTaskType = TaskType::FLASHCARD;
        $studyItem->nextReviewAt = CarbonImmutable::now();

        return $studyItem;
    }

    /**
     * @param Review[] $reviews
     */
    public static function reconstitute(
        StudyItemId     $id,
        string          $studySessionId,
        UserId          $userId,
        string          $flashcardId,
        AnswerDirection $nextAnswerDirection,
        StudyLevel      $studyLevel,
        TaskType        $nextTaskType,
        CarbonImmutable $nextReviewAt,
        array           $reviews,
    ): self {
        $studyItem = new self();

        $studyItem->id = $id;
        $studyItem->studySessionId = $studySessionId;
        $studyItem->userId = $userId;
        $studyItem->flashcardId = $flashcardId;
        $studyItem->nextAnswerDirection = $nextAnswerDirection;
        $studyItem->studyLevel = $studyLevel;
        $studyItem->nextTaskType = $nextTaskType;
        $studyItem->nextReviewAt = $nextReviewAt;
        $studyItem->reviews = $reviews;

        return $studyItem;
    }

    public function applyReview(
        ReviewResult $result,
    ): void {
        $this->reviews[] = Review::create(
            taskType: $this->getNextTaskType(),
            answerDirection: $this->nextAnswerDirection,
            result: $result,
            occurredAt: CarbonImmutable::now(),
        );


        $calculator = new StudyProgressCalculator($this);
        $studyProgress = $calculator->calculate();

        $this->nextTaskType = $studyProgress->nextTaskType;
        $this->nextReviewAt = $studyProgress->nextReviewAt;
        $this->studyLevel = $studyProgress->studyLevel;
        $this->nextAnswerDirection = $studyProgress->nextAnswerDirection;
    }


    public function getId(): StudyItemId
    {
        return $this->id;
    }

    public function getStudySessionId(): string
    {
        return $this->studySessionId;
    }

    public function getUserId(): UserId
    {
        return $this->userId;
    }

    public function getFlashcardId(): string
    {
        return $this->flashcardId;
    }

    public function getNextAnswerDirection(): AnswerDirection
    {
        return $this->nextAnswerDirection;
    }

    public function getStudyLevel(): StudyLevel
    {
        return $this->studyLevel;
    }

    public function getNextTaskType(): TaskType
    {
        return $this->nextTaskType;
    }

    public function getNextReviewAt(): CarbonImmutable
    {
        return $this->nextReviewAt;
    }

    /** @return Review[] */
    public function getReviews(): array
    {
        return $this->reviews;
    }

}
