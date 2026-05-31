<?php

namespace App\Modules\Study\Application\Ports\DTO\Flashcard;

use App\Kernel\DTO\DTO;

readonly class FlashcardDTO extends DTO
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
