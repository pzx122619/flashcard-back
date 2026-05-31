<?php

namespace App\Modules\Study\Application\DTO\StudySession;

use App\Kernel\DTO\SerializableDTO;

readonly class FlashcardSetDTO extends SerializableDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public int $flashcardsCount,
    ) {
    }
}
