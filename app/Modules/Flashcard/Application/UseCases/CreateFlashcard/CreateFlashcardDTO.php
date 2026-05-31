<?php

namespace App\Modules\Flashcard\Application\UseCases\CreateFlashcard;

use App\Kernel\DTO\DTO;

readonly class CreateFlashcardDTO extends DTO
{
    public function __construct(
        public string $flashcardSetId,
        public string $front,
        public string $back,
        public string $frontLanguageCode,
        public string $backLanguageCode,
    ) {
    }
}
