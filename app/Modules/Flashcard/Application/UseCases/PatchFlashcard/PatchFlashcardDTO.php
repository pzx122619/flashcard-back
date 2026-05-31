<?php

namespace App\Modules\Flashcard\Application\UseCases\PatchFlashcard;

use App\Kernel\DTO\DTO;

readonly class PatchFlashcardDTO extends DTO
{
    public function __construct(
        public ?string $front,
        public ?string $back,
        public ?string $frontLanguageCode,
        public ?string $backLanguageCode,
    ) {
    }
}
