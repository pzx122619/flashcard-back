<?php

namespace App\Modules\Study\Domain\ValueObjects;

use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use Carbon\CarbonImmutable;

final readonly class StudyProgress
{
    public function __construct(
        public StudyLevel $studyLevel,
        public TaskType $nextTaskType,
        public AnswerDirection $nextAnswerDirection,
        public CarbonImmutable $nextReviewAt,
    ) {
    }
}
