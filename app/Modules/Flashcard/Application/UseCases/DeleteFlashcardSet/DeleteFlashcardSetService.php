<?php

namespace App\Modules\Flashcard\Application\UseCases\DeleteFlashcardSet;

use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\Services\DeleteFlashcardService as DeleteFlashcardApplicationService;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFlashcardSetService;
use Illuminate\Support\Facades\DB;

final class DeleteFlashcardSetService
{
    public function __construct(
        private ResolveOwnedFlashcardSetService $resolveOwnedFlashcardSetService,
        private DeleteFlashcardApplicationService $deleteFlashcardService,
    ) {
    }

    public function execute(string $flashcardSetId): void
    {
        DB::transaction(function () use ($flashcardSetId) {
            $flashcardSet = $this->resolveOwnedFlashcardSetService->execute($flashcardSetId);

            if ($flashcardSet === null) {
                throw new FlashcardSetNotFoundException();
            }

            $flashcards = $flashcardSet->flashcards()->get();

            foreach ($flashcards as $flashcard) {
                $this->deleteFlashcardService->execute($flashcard);
            }

            $flashcardSet->delete();
        });
    }
}
