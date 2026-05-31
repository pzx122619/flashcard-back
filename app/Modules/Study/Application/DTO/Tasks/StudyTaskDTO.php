<?php

namespace App\Modules\Study\Application\DTO\Tasks;

use App\Kernel\DTO\SerializableDTO;
use App\Modules\Study\Domain\Enums\TaskType;
use App\Modules\Study\Domain\ValueObjects\StudyItemId;

final readonly class StudyTaskDTO extends SerializableDTO
{
    public function __construct(
        public TaskType $taskType,
        public StudyItemId $studyItemId,
        public SerializableDTO $payload,
    ) {
    }
}
