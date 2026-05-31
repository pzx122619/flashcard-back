<?php

namespace App\Modules\Flashcard\Application\UseCases\PatchFlashcard;

use App\Modules\Flashcard\Application\DTO\Flashcard\FlashcardDTO;
use App\Modules\Flashcard\Application\Exceptions\FlashcardNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FlashcardMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFlashcardService;

final class PatchFlashcardService
{
    public function __construct(
        private ResolveOwnedFlashcardService $resolveOwnedFlashcardService,
        private FlashcardMapper $flashcardMapper,
    ) {
    }

    public function execute(string $flashcardId, PatchFlashcardDTO $dto): FlashcardDTO
    {
        $flashcard = $this->resolveOwnedFlashcardService->execute($flashcardId);

        if ($flashcard === null) {
            throw new FlashcardNotFoundException();
        }

        if ($dto->front !== null) {
            $flashcard->front = $dto->front;
        }

        if ($dto->back !== null) {
            $flashcard->back = $dto->back;
        }

        if ($dto->frontLanguageCode !== null) {
            $flashcard->front_language_code = $dto->frontLanguageCode;
        }

        if ($dto->backLanguageCode !== null) {
            $flashcard->back_language_code = $dto->backLanguageCode;
        }

        $flashcard->save();

        return $this->flashcardMapper->toDTO($flashcard->refresh());
    }
}
