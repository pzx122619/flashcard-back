<?php

namespace App\Modules\Flashcard\Application\UseCases\ListParentFolders;

use App\Modules\Flashcard\Application\DTO\Folder\FolderDTO;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FolderMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFolderService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use Illuminate\Support\Collection;

final class ListParentFoldersService
{
    public function __construct(
        private ResolveOwnedFolderService $resolveOwnedFolderService,
        private FolderMapper $folderMapper,
    ) {
    }

    /**
     * @return Collection<array-key, FolderDTO>
     */
    public function execute(string $folderId): Collection
    {
        $folder = $this->resolveOwnedFolderService->execute($folderId);

        if ($folder === null) {
            throw new FolderNotFoundException();
        }

        $parentFolders = collect();
        $parentId = $folder->parent_id;
        $visitedFolderIds = [$folder->id => true];

        while ($parentId !== null) {
            if (isset($visitedFolderIds[$parentId])) {
                break;
            }

            $parentFolder = Folder::query()
                ->whereKey($parentId)
                ->where('user_id', $folder->user_id)
                ->first();

            if ($parentFolder === null) {
                break;
            }

            $parentFolders->prepend(
                $this->folderMapper->toDTO($parentFolder)
            );

            $visitedFolderIds[$parentFolder->id] = true;
            $parentId = $parentFolder->parent_id;
        }

        return $parentFolders->values();
    }
}
