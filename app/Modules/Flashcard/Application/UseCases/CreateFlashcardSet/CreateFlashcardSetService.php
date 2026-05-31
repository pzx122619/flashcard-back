<?php

namespace App\Modules\Flashcard\Application\UseCases\CreateFlashcardSet;

use App\Modules\Flashcard\Application\DTO\FlashcardSet\FlashcardSetDTO;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FlashcardSetMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFolderService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use Illuminate\Support\Facades\DB;

final class CreateFlashcardSetService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
        private ResolveOwnedFolderService $resolveOwnedFolderService,
        private FlashcardSetMapper $flashcardSetMapper,
    ) {
    }

    public function execute(CreateFlashcardSetDTO $dto): FlashcardSetDTO
    {
        return DB::transaction(function () use ($dto) {
            $folder = null;

            if ($dto->folderId !== null) {
                $folder = $this->resolveOwnedFolderService->execute($dto->folderId);
                if ($folder === null) {
                    throw new FolderNotFoundException();
                }
            }


            $flashcardSet = new FlashcardSet();
            $flashcardSet->user_id = (string) $this->currentUserProvider->getId();
            $flashcardSet->folder_id = $folder?->id;
            $flashcardSet->name = $dto->name;
            $flashcardSet->front_language_code = $dto->frontLanguageCode;
            $flashcardSet->back_language_code = $dto->backLanguageCode;
            $flashcardSet->save();

            return $this->flashcardSetMapper->toDTO($flashcardSet);
        });
    }
}
