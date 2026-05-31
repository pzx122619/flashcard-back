<?php

namespace App\Modules\Flashcard\Application\UseCases\CreateFlashcardSet;

use App\Kernel\DTO\DTO;

readonly class CreateFlashcardSetDTO extends DTO
{
    public function __construct(
        public string $name,
        public ?string $folderId,
        public string $frontLanguageCode,
        public string $backLanguageCode,
    ) {
    }
}
