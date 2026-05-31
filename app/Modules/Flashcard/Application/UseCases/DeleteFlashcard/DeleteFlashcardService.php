<?php

namespace App\Modules\Flashcard\Application\UseCases\DeleteFlashcard;

use App\Modules\Flashcard\Application\Exceptions\FlashcardNotFoundException;
use App\Modules\Flashcard\Application\Services\DeleteFlashcardService as DeleteFlashcardApplicationService;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFlashcardService;

final class DeleteFlashcardService
{
    public function __construct(
        private ResolveOwnedFlashcardService $resolveOwnedFlashcardService,
        private DeleteFlashcardApplicationService $deleteFlashcardService,
    ) {
    }

    public function execute(string $flashcardId): void
    {
        $flashcard = $this->resolveOwnedFlashcardService->execute($flashcardId);

        if ($flashcard === null) {
            throw new FlashcardNotFoundException();
        }

        $this->deleteFlashcardService->execute($flashcard);
    }
}
