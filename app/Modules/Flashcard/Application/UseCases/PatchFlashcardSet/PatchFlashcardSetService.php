<?php

namespace App\Modules\Flashcard\Application\UseCases\PatchFlashcardSet;

use App\Modules\Flashcard\Application\DTO\FlashcardSet\FlashcardSetDTO;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FlashcardSetMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFlashcardSetService;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFolderService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;

final class PatchFlashcardSetService
{
    public function __construct(
        private ResolveOwnedFlashcardSetService $resolveOwnedFlashcardSetService,
        private ResolveOwnedFolderService $resolveOwnedFolderService,
        private FlashcardSetMapper $flashcardSetMapper,
    ) {
    }

    public function execute(string $flashcardSetId, PatchFlashcardSetDTO $dto): FlashcardSetDTO
    {
        $flashcardSet = $this->resolveOwnedFlashcardSetService->execute($flashcardSetId);

        if ($flashcardSet === null) {
            throw new FlashcardSetNotFoundException();
        }

        if ($dto->folderIdProvided) {
            $this->patchFolderId($flashcardSet, $dto->folderId);
        }

        if ($dto->name !== null) {
            $flashcardSet->name = $dto->name;
        }

        if ($dto->frontLanguageCode !== null) {
            $flashcardSet->front_language_code = $dto->frontLanguageCode;
        }

        if ($dto->backLanguageCode !== null) {
            $flashcardSet->back_language_code = $dto->backLanguageCode;
        }

        $flashcardSet->save();

        return $this->flashcardSetMapper->toDTO($flashcardSet->refresh());
    }

    /**
     * @throws FolderNotFoundException
     */
    private function patchFolderId(FlashcardSet $flashcardSet, ?string $folderId): void
    {
        if ($folderId === null) {
            $flashcardSet->folder_id = null;
        } else {
            $folder = $this->resolveOwnedFolderService->execute($folderId);

            if ($folder === null) {
                throw new FolderNotFoundException();
            }

            $flashcardSet->folder_id = $folder->id;
        }
    }
}
