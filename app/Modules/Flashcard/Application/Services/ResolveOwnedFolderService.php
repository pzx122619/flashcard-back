<?php

namespace App\Modules\Flashcard\Application\Services;

use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;

final class ResolveOwnedFolderService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
    ) {
    }

    public function execute(string $folderId): ?Folder
    {
        return Folder::query()
            ->whereKey($folderId)
            ->lockForUpdate()
            ->where('user_id', (string) $this->currentUserProvider->getId())
            ->first();
    }
}
