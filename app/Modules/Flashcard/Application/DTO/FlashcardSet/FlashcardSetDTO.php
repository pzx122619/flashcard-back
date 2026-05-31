<?php

namespace App\Modules\Flashcard\Application\DTO\FlashcardSet;

use App\Kernel\DTO\SerializableDTO;

readonly class FlashcardSetDTO extends SerializableDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $folderId,
        public ?string $frontLanguageCode,
        public ?string $backLanguageCode,
    ) {
    }
}
