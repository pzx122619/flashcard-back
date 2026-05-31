<?php

namespace App\Modules\Study\Domain\Calculators;

use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Entities\Review;
use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\ReviewResult;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\ValueObjects\StudyProgress;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class StudyProgressCalculator
{
    public function __construct(
        protected StudyItem $studyItem,
    ) {
    }

    public function calculate(): StudyProgress
    {
        $nextAnswerDirection = AnswerDirection::FRONT_TO_BACK;
        if ($this->hasCorrectTypingOnBothSides()) {
            $studyLevel = StudyLevel::LEARNED;
            $nextTaskType = TaskType::TYPING;
        } elseif ($this->hasMultipleCorrectMultipleChoiceReviews()) {
            if ($this->hasCorrectTyping()) {
                $nextAnswerDirection = AnswerDirection::BACK_TO_FRONT;
            }
            $nextTaskType = TaskType::TYPING;
            $studyLevel = StudyLevel::UNDERSTOOD;
        } elseif ($this->hasAnyCorrectReview()) {
            if ($this->hasMultipleCorrectNonTypingReviews()) {
                $nextAnswerDirection = AnswerDirection::BACK_TO_FRONT;
            }
            $nextTaskType = TaskType::MULTIPLE_CHOICE;
            $studyLevel = StudyLevel::RECOGNIZED;
        } else {
            $nextTaskType = TaskType::FLASHCARD;
            $studyLevel = StudyLevel::UNKNOWN;
        }

        return new StudyProgress(
            studyLevel: $studyLevel,
            nextTaskType: $nextTaskType,
            nextAnswerDirection: $nextAnswerDirection,
            nextReviewAt: $this->resolveNextReviewAt(),
        );
    }

    private function resolveNextReviewAt(
    ): CarbonImmutable {
        $review = $this->getLastReview();

        if ($review === null) {
            return CarbonImmutable::now();
        }

        if ($review->getResult() === ReviewResult::INCORRECT) {
            return $review->getOccurredAt()->addMinutes(2);
        } else {
            return $review->getOccurredAt()->addMinutes(10);
        }
    }

    private function hasCorrectTypingOnBothSides(): bool
    {
        $reviews = $this->getReviews();

        /** @var Collection<string, Collection<array-key, Review>> $groupedTypingReviews */
        $groupedTypingReviews = $reviews->where(
            fn (Review $review) => $review->getTaskType() === TaskType::TYPING
        )->groupBy(
            fn (Review $review) => $review->getAnswerDirection()->value
        );


        foreach ($groupedTypingReviews as $reviews) {
            if ($reviews->isEmpty()) {
                return false;
            }
        }

        return $groupedTypingReviews->count() === 2;
    }

    private function hasCorrectTyping(): bool
    {
        $reviews = $this->getReviews();

        return $reviews->where(
            fn (Review $review) => $review->getTaskType() === TaskType::TYPING
        )->where(
            fn (Review $review) => $review->getResult() === ReviewResult::CORRECT
        )->isNotEmpty();
    }

    private function hasMultipleCorrectNonTypingReviews(): bool
    {
        $reviews = $this->getReviews();

        return $reviews->where(
            fn (Review $review) => $review->getTaskType() !== TaskType::TYPING
        )->where(
            fn (Review $review) => $review->getResult() === ReviewResult::CORRECT
        )->count() > 1;
    }

    private function hasMultipleCorrectMultipleChoiceReviews(): bool
    {
        $reviews = $this->getReviews();

        return $reviews->where(
            fn (Review $review) => $review->getTaskType() === TaskType::MULTIPLE_CHOICE
        )->where(
            fn (Review $review) => $review->getResult() === ReviewResult::CORRECT
        )->count() > 1;
    }
    private function hasAnyCorrectReview(): bool
    {
        $reviews = $this->getReviews();

        return $reviews->where(
            fn (Review $review) => $review->getResult() === ReviewResult::CORRECT
        )->isNotEmpty();
    }

    private function getLastReview(): ?Review
    {
        $reviews = $this->getReviews();
        return $reviews->last();
    }

    /**
     * @return Collection<array-key, Review>
     */
    private function getReviews(): Collection
    {
        return new Collection($this->studyItem->getReviews());
    }
}
