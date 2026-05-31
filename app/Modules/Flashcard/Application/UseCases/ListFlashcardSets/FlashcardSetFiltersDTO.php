<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFlashcardSets;

use App\Kernel\DTO\DTO;

readonly class FlashcardSetFiltersDTO extends DTO
{
    public function __construct(
        public ?string $name,
        public ?bool $folderIdProvided,
        public ?string $folderId,
    ) {
    }
}
