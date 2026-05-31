<?php

namespace App\Modules\Flashcard\Application\DTO\Flashcard;

use App\Kernel\DTO\SerializableDTO;

readonly class FlashcardDTO extends SerializableDTO
{
    public function __construct(
        public string $id,
        public string $flashcardSetId,
        public string $front,
        public string $back,
        public string $frontLanguageCode,
        public string $backLanguageCode,
    ) {
    }
}
