<?php

namespace App\Modules\Flashcard\Application\Mappers;

use App\Modules\Flashcard\Application\DTO\FlashcardSet\FlashcardSetDTO;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;

final class FlashcardSetMapper
{
    public function toDTO(FlashcardSet $flashcardSet): FlashcardSetDTO
    {
        return new FlashcardSetDTO(
            id: $flashcardSet->id,
            name: $flashcardSet->name,
            folderId: $flashcardSet->folder_id,
            frontLanguageCode: $flashcardSet->front_language_code,
            backLanguageCode: $flashcardSet->back_language_code,
        );
    }
}
