<?php

namespace App\Modules\Flashcard\Application\UseCases\UpdateFolder;

use App\Modules\Flashcard\Application\DTO\Folder\FolderDTO;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Exceptions\InvalidFolderParentException;
use App\Modules\Flashcard\Application\Mappers\FolderMapper;
use App\Modules\Flashcard\Application\Services\EnsureFolderNameIsUniqueService;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFolderService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use Illuminate\Support\Facades\DB;

final class UpdateFolderService
{
    public function __construct(
        private ResolveOwnedFolderService $resolveOwnedFolderService,
        private EnsureFolderNameIsUniqueService $ensureFolderNameIsUniqueService,
        private FolderMapper $folderMapper,
    ) {
    }

    public function execute(string $folderId, UpdateFolderDTO $dto): FolderDTO
    {
        return DB::transaction(function () use ($folderId, $dto) {

            $folder = $this->resolveOwnedFolderService->execute($folderId);

            if ($folder === null) {
                throw new FolderNotFoundException();
            }

            $parentFolder = null;

            if ($dto->parentId !== null) {
                $parentFolder = $this->resolveOwnedFolderService->execute($dto->parentId);
            }

            if ($dto->parentId !== null && $parentFolder === null) {
                throw new FolderNotFoundException();
            }

            if ($parentFolder !== null && $this->createsCycle($folder, $parentFolder)) {
                throw new InvalidFolderParentException();
            }

            $this->ensureFolderNameIsUniqueService->execute(
                userId: $folder->user_id,
                name: $dto->name,
                parentId: $parentFolder?->id,
                ignoredFolderId: $folder->id,
            );

            $folder->name = $dto->name;
            $folder->parent_id = $parentFolder?->id;
            $folder->save();

            return $this->folderMapper->toDTO($folder->refresh());
        });
    }

    private function createsCycle(Folder $folder, Folder $parentFolder): bool
    {
        if ($folder->id === $parentFolder->id) {
            return true;
        }

        $visitedFolderIds = [];
        $currentFolder = $parentFolder;

        while ($currentFolder !== null) {
            if ($currentFolder->id === $folder->id) {
                return true;
            }

            if (isset($visitedFolderIds[$currentFolder->id])) {
                return false;
            }

            $visitedFolderIds[$currentFolder->id] = true;

            if ($currentFolder->parent_id === null) {
                return false;
            }

            $currentFolder = $this->resolveOwnedFolderService->execute($currentFolder->parent_id);
        }

        return false;
    }
}
