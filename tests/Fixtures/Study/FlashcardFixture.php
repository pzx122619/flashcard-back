<?php

namespace Tests\Fixtures\Study;

use App\Modules\Study\Application\Ports\DTO\Flashcard\FlashcardDTO;
use App\Modules\Study\Application\Ports\DTO\FlashcardSet\FlashcardSetDTO;

trait FlashcardFixture
{
    public function getFlashcardSetDTO(string $id): FlashcardSetDTO
    {
        return new FlashcardSetDTO(
            id: $id,
            name: 'Test'
        );
    }

    public function getFlashcardDTO(
        string $id,
        string $flashcardSetId,
        string $front = 'kot',
        string $back = 'cat',
        string $frontLanguageCode = 'pl',
        string $backLanguageCode = 'en',
    ): FlashcardDTO {
        return new FlashcardDTO(
            id: $id,
            flashcardSetId: $flashcardSetId,
            front: $front,
            back: $back,
            frontLanguageCode: $frontLanguageCode,
            backLanguageCode: $backLanguageCode,
        );
    }
}
