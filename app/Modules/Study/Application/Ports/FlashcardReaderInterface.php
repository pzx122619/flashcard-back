<?php

namespace App\Modules\Study\Application\Ports;

use App\Modules\Study\Application\Ports\DTO\Flashcard\FlashcardDTO;
use App\Modules\Study\Application\Ports\DTO\FlashcardSet\FlashcardSetDTO;

interface FlashcardReaderInterface
{
    /**
     * @param string $flashcardSetId
     * @return FlashcardDTO[]
     */
    public function getFlashcards(string $flashcardSetId): array;

    public function countFlashcards(string $flashcardSetId): int;

    public function findFlashcardSet(string $flashcardSetId): ?FlashcardSetDTO;

    public function findFlashcard(string $getFlashcardId): ?FlashcardDTO;

    /**
     * @return FlashcardDTO[]
     */
    public function getRandomFlashcardsFromSet(string $flashcardSetId, int $limit, array $excludeFlashcardIds = []): array;
}
