<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFlashcards;

use App\Modules\Flashcard\Application\DTO\Flashcard\FlashcardDTO;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FlashcardMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFlashcardSetService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use Illuminate\Support\Collection;

final class ListFlashcardsService
{
    public function __construct(
        private ResolveOwnedFlashcardSetService $resolveOwnedFlashcardSetService,
        private FlashcardMapper $flashcardMapper,
    ) {
    }

    /**
     * @return Collection<array-key, FlashcardDTO>
     */
    public function execute(string $flashcardSetId): Collection
    {
        $flashcardSet = $this->resolveOwnedFlashcardSetService->execute($flashcardSetId);

        if ($flashcardSet === null) {
            throw new FlashcardSetNotFoundException();
        }

        return Flashcard::query()
            ->where('user_id', $flashcardSet->user_id)
            ->where('flashcard_set_id', $flashcardSet->id)
            ->orderBy('created_at')
            ->get()
            ->map(fn (Flashcard $flashcard): FlashcardDTO => $this->flashcardMapper->toDTO($flashcard));
    }
}
