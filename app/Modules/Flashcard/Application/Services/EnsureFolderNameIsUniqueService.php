<?php

namespace App\Modules\Flashcard\Application\Services;

use App\Modules\Flashcard\Application\Exceptions\FolderNameAlreadyUsedException;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;

final class EnsureFolderNameIsUniqueService
{
    public function execute(
        string $userId,
        string $name,
        ?string $parentId,
        ?string $ignoredFolderId = null,
    ): void {
        $query = Folder::query()
            ->where('user_id', $userId)
            ->where('name', $name)
            ->lockForUpdate()
            ->when(
                $parentId === null,
                fn ($query) => $query->whereNull('parent_id'),
                fn ($query) => $query->where('parent_id', $parentId),
            );

        if ($ignoredFolderId !== null) {
            $query->where('id', '!=', $ignoredFolderId);
        }

        if ($query->exists()) {
            throw new FolderNameAlreadyUsedException();
        }
    }
}
