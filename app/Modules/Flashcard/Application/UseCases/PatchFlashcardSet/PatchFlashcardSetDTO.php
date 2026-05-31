<?php

namespace App\Modules\Flashcard\Application\UseCases\PatchFlashcardSet;

use App\Kernel\DTO\DTO;

readonly class PatchFlashcardSetDTO extends DTO
{
    public function __construct(
        public ?string $name,
        public bool $folderIdProvided,
        public ?string $folderId,
        public ?string $frontLanguageCode,
        public ?string $backLanguageCode,
    ) {
    }
}
