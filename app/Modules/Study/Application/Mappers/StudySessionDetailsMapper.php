<?php

namespace App\Modules\Study\Application\Mappers;

use App\Modules\Study\Application\DTO\StudySession\FlashcardSetDTO;
use App\Modules\Study\Application\DTO\StudySession\StudySessionDetailsDTO;
use App\Modules\Study\Application\Ports\DTO\FlashcardSet\FlashcardSetDTO as PortFlashcardSetDTO;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;

final class StudySessionDetailsMapper
{
    public function toDto(
        StudySession $session,
        PortFlashcardSetDTO $set,
        int $flashcardsCount,
        int $learnedFlashcardsCount,
    ): StudySessionDetailsDTO {
        return new StudySessionDetailsDTO(
            id: $session->id,
            startedAt: $session->started_at,
            flashcardSet: new FlashcardSetDto(
                id: $set->id,
                name: $set->name,
                flashcardsCount: $flashcardsCount,
            ),
            learnedFlashcardsCount: $learnedFlashcardsCount,
        );
    }
}
