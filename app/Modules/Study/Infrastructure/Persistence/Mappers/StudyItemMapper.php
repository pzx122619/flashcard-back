<?php

namespace App\Modules\Study\Infrastructure\Persistence\Mappers;

use App\Modules\Shared\Domain\ValueObjects\UserId;
use App\Modules\Study\Domain\Aggregates\StudyItem;
use App\Modules\Study\Domain\Entities\Review;
use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\ReviewResult;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;
use App\Modules\Study\Infrastructure\Persistence\Models\StudyItemDocument;
use Carbon\CarbonImmutable;

class StudyItemMapper
{
    public function toDomain(StudyItemDocument $document): StudyItem
    {
        return StudyItem::reconstitute(
            id: StudyItemId::fromString($document->id),
            studySessionId: $document->study_session_id,
            userId: UserId::fromString($document->user_id),
            flashcardId: $document->flashcard_id,
            nextAnswerDirection: $this->resolveAnswerDirection($document->next_answer_direction),
            studyLevel: $this->resolveStudyLevel($document->study_level),
            nextTaskType: $this->resolveTaskType($document->next_task_type),
            nextReviewAt: CarbonImmutable::parse($document->next_review_at),
            reviews: array_map(
                static fn (array $review): Review => Review::reconstitute(
                    taskType: TaskType::from($review['review_type']),
                    answerDirection: AnswerDirection::from($review['answer_direction']),
                    result: ReviewResult::from($review['result']),
                    occurredAt: CarbonImmutable::parse($review['occurred_at']),
                ),
                $document->reviews,
            ),
        );
    }

    private function resolveAnswerDirection(AnswerDirection|string|null $answerDirection): AnswerDirection
    {
        if ($answerDirection instanceof AnswerDirection) {
            return $answerDirection;
        }

        return AnswerDirection::from($answerDirection);
    }

    private function resolveStudyLevel(StudyLevel|string $studyLevel): StudyLevel
    {
        if ($studyLevel instanceof StudyLevel) {
            return $studyLevel;
        }

        return StudyLevel::from($studyLevel);
    }

    private function resolveTaskType(TaskType|string $taskType): TaskType
    {
        if ($taskType instanceof TaskType) {
            return $taskType;
        }

        return TaskType::from($taskType);
    }
}
