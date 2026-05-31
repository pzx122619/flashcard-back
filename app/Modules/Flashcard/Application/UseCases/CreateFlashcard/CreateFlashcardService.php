<?php

namespace App\Modules\Flashcard\Application\UseCases\CreateFlashcard;

use App\Modules\Flashcard\Application\DTO\Flashcard\FlashcardDTO;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FlashcardMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFlashcardSetService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use Illuminate\Support\Facades\DB;

final class CreateFlashcardService
{
    public function __construct(
        private ResolveOwnedFlashcardSetService $resolveOwnedFlashcardSetService,
        private FlashcardMapper $flashcardMapper,
    ) {
    }

    public function execute(CreateFlashcardDTO $dto): FlashcardDTO
    {
        return DB::transaction(function () use ($dto) {
            $flashcardSet = $this->resolveOwnedFlashcardSetService->execute($dto->flashcardSetId);

            if ($flashcardSet === null) {
                throw new FlashcardSetNotFoundException();
            }

            $flashcard = new Flashcard();
            $flashcard->user_id = $flashcardSet->user_id;
            $flashcard->flashcard_set_id = $flashcardSet->id;
            $flashcard->front = $dto->front;
            $flashcard->back = $dto->back;
            $flashcard->front_language_code = $dto->frontLanguageCode;
            $flashcard->back_language_code = $dto->backLanguageCode;
            $flashcard->save();

            return $this->flashcardMapper->toDTO($flashcard);
        });
    }
}
