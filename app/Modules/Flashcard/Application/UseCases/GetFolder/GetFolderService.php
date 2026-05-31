<?php

namespace App\Modules\Flashcard\Application\UseCases\GetFolder;

use App\Modules\Flashcard\Application\DTO\Folder\FolderDTO;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FolderMapper;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFolderService;

final class GetFolderService
{
    public function __construct(
        private ResolveOwnedFolderService $resolveOwnedFolderService,
        private FolderMapper $folderMapper,
    ) {
    }

    public function execute(string $folderId): FolderDTO
    {
        $folder = $this->resolveOwnedFolderService->execute($folderId);

        if ($folder === null) {
            throw new FolderNotFoundException();
        }

        return $this->folderMapper->toDTO($folder);
    }
}
