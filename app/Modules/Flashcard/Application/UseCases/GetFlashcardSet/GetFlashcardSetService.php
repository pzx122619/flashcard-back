<?php

namespace App\Modules\Flashcard\Application\UseCases\GetFlashcardSet;

use App\Modules\Flashcard\Application\DTO\FlashcardSet\FlashcardSetDTO;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FlashcardSetMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFlashcardSetService;

final class GetFlashcardSetService
{
    public function __construct(
        private ResolveOwnedFlashcardSetService $resolveOwnedFlashcardSetService,
        private FlashcardSetMapper $flashcardSetMapper,
    ) {
    }

    public function execute(string $flashcardSetId): FlashcardSetDTO
    {
        $flashcardSet = $this->resolveOwnedFlashcardSetService->execute($flashcardSetId);

        if ($flashcardSet === null) {
            throw new FlashcardSetNotFoundException();
        }

        return $this->flashcardSetMapper->toDTO($flashcardSet);
    }
}
