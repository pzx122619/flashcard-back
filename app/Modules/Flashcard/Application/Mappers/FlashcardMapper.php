<?php

namespace App\Modules\Flashcard\Application\Mappers;

use App\Modules\Flashcard\Application\DTO\Flashcard\FlashcardDTO;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;

final class FlashcardMapper
{
    public function toDTO(Flashcard $flashcard): FlashcardDTO
    {
        return new FlashcardDTO(
            id: $flashcard->id,
            flashcardSetId: $flashcard->flashcard_set_id,
            front: $flashcard->front,
            back: $flashcard->back,
            frontLanguageCode: $flashcard->front_language_code,
            backLanguageCode: $flashcard->back_language_code,
        );
    }
}
