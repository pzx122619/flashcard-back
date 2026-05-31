<?php

namespace App\Modules\Study\Domain\Entities;

use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\ReviewResult;
use App\Modules\Study\Domain\Enums\TaskType;
use Carbon\CarbonImmutable;

class Review
{
    private TaskType $taskType;
    private AnswerDirection $answerDirection;
    private ReviewResult $result;
    private CarbonImmutable $occurredAt;
    private function __construct()
    {
    }

    public static function create(TaskType $taskType, AnswerDirection $answerDirection, ReviewResult $result, CarbonImmutable $occurredAt): self
    {
        $review = new self();
        $review->taskType = $taskType;
        $review->answerDirection = $answerDirection;
        $review->result = $result;
        $review->occurredAt = $occurredAt;
        return $review;
    }

    public static function reconstitute(TaskType $taskType, AnswerDirection $answerDirection, ReviewResult $result, CarbonImmutable $occurredAt): self
    {
        $review = new self();
        $review->taskType = $taskType;
        $review->answerDirection = $answerDirection;
        $review->result = $result;
        $review->occurredAt = $occurredAt;
        return $review;
    }

    public function getTaskType(): TaskType
    {
        return $this->taskType;
    }

    public function getResult(): ReviewResult
    {
        return $this->result;
    }

    public function getOccurredAt(): CarbonImmutable
    {
        return $this->occurredAt;
    }

    public function getAnswerDirection(): AnswerDirection
    {
        return $this->answerDirection;
    }

    public function toArray(): array
    {
        return [
            'review_type' => $this->taskType->value,
            'result' => $this->result->value,
            'answer_direction' => $this->answerDirection->value,
            'occurred_at' => $this->occurredAt->toDateTimeString(),
        ];
    }
}
