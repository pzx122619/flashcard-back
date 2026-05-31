<?php

namespace App\Modules\Study\Application\DTO\StudySession;

use App\Kernel\DTO\SerializableDTO;
use Carbon\CarbonImmutable;

readonly class StudySessionDTO extends SerializableDTO
{
    public function __construct(
        public string $id,
        public string $userId,
        public string $flashcardSetId,
        public CarbonImmutable $startedAt,
        public ?CarbonImmutable $finishedAt,
    ) {
    }
}
