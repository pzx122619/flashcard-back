<?php

namespace App\Modules\Flashcard\Application\UseCases\CreateFolder;

use App\Modules\Flashcard\Application\DTO\Folder\FolderDTO;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Mappers\FolderMapper;
use App\Modules\Flashcard\Application\Services\EnsureFolderNameIsUniqueService;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFolderService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use Illuminate\Support\Facades\DB;

final class CreateFolderService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
        private ResolveOwnedFolderService $resolveOwnedFolderService,
        private EnsureFolderNameIsUniqueService $ensureFolderNameIsUniqueService,
        private FolderMapper $folderMapper,
    ) {
    }

    public function execute(CreateFolderDTO $dto): FolderDTO
    {
        return DB::transaction(function () use ($dto) {
            $userId = (string) $this->currentUserProvider->getId();
            $parentFolder = null;

            if ($dto->parentId !== null) {
                $parentFolder = $this->resolveOwnedFolderService->execute($dto->parentId);
            }

            if ($dto->parentId !== null && $parentFolder === null) {
                throw new FolderNotFoundException();
            }

            $this->ensureFolderNameIsUniqueService->execute(
                userId: $userId,
                name: $dto->name,
                parentId: $parentFolder?->id,
            );

            $folder = new Folder();
            $folder->user_id = $userId;
            $folder->name = $dto->name;
            $folder->parent_id = $parentFolder?->id;
            $folder->save();

            return $this->folderMapper->toDTO($folder);
        });
    }
}
