<?php

namespace App\Modules\Flashcard\Infrastructure\Integrations\Study;

use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Study\Application\Ports\DTO\Flashcard\FlashcardDTO;
use App\Modules\Study\Application\Ports\DTO\FlashcardSet\FlashcardSetDTO;
use App\Modules\Study\Application\Ports\FlashcardReaderInterface;

class EloquentFlashcardReader implements FlashcardReaderInterface
{
    public function getFlashcards(string $flashcardSetId): array
    {
        return Flashcard::query()
            ->where('flashcard_set_id', $flashcardSetId)
            ->get([
                'id',
                'flashcard_set_id',
                'front',
                'back',
                'front_language_code',
                'back_language_code',
            ])
            ->map(fn (Flashcard $flashcard) => $this->getFlashcardDTO($flashcard))
            ->values()->toArray();
    }

    public function countFlashcards(string $flashcardSetId): int
    {
        return Flashcard::query()
        ->where('flashcard_set_id', $flashcardSetId)
        ->count();
    }

    public function findFlashcardSet(string $flashcardSetId): ?FlashcardSetDTO
    {
        $flashcardSet = FlashcardSet::find($flashcardSetId);

        if ($flashcardSet === null) {
            return null;
        }

        return new FlashcardSetDTO(
            id: $flashcardSet->id,
            name: $flashcardSet->name,
        );
    }

    public function findFlashcard(string $getFlashcardId): ?FlashcardDTO
    {
        $flashcard = Flashcard::query()->find($getFlashcardId);
        if ($flashcard === null) {
            return null;
        }

        return $this->getFlashcardDTO($flashcard);
    }

    public function getRandomFlashcardsFromSet(string $flashcardSetId, int $limit, array $excludeFlashcardIds = []): array
    {
        return Flashcard::query()
            ->where('flashcard_set_id', $flashcardSetId)
            ->whereNotIn('id', $excludeFlashcardIds)
            ->inRandomOrder()
            ->limit($limit)
            ->get([
                'id',
                'flashcard_set_id',
                'front',
                'back',
                'front_language_code',
                'back_language_code',
            ])
            ->map(fn (Flashcard $flashcard) => $this->getFlashcardDTO($flashcard))
            ->values()->toArray();
    }

    private function getFlashcardDTO(Flashcard $flashcard): FlashcardDTO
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
