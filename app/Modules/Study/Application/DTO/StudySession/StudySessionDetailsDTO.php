<?php

namespace App\Modules\Study\Application\DTO\StudySession;

use App\Kernel\DTO\SerializableDTO;
use Carbon\CarbonImmutable;

readonly class StudySessionDetailsDTO extends SerializableDTO
{
    public function __construct(
        public string           $id,
        public CarbonImmutable  $startedAt,
        public FlashcardSetDTO  $flashcardSet,
        public int              $learnedFlashcardsCount,
    ) {
    }
}
