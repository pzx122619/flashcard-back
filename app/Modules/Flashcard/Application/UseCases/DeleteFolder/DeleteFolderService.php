<?php

namespace App\Modules\Flashcard\Application\UseCases\DeleteFolder;

use App\Modules\Flashcard\Application\Exceptions\FolderHasFlashcardSetsException;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Services\ResolveOwnedFolderService;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use Illuminate\Support\Facades\DB;

final class DeleteFolderService
{
    public function __construct(
        private ResolveOwnedFolderService $resolveOwnedFolderService,
    ) {
    }

    public function execute(string $folderId): void
    {
        DB::transaction(function () use ($folderId) {
            $folder = $this->resolveOwnedFolderService->execute($folderId);

            if ($folder === null) {
                throw new FolderNotFoundException();
            }

            if ($this->containsFlashcardSets($folder)) {
                throw new FolderHasFlashcardSetsException();
            }

            $folder->delete();
        });
    }

    private function containsFlashcardSets(Folder $folder): bool
    {
        $folderIds = [];
        $pendingFolderIds = [$folder->id];

        while ($pendingFolderIds !== []) {
            $currentFolderIds = $pendingFolderIds;
            $pendingFolderIds = [];

            foreach ($currentFolderIds as $currentFolderId) {
                if (isset($folderIds[$currentFolderId])) {
                    continue;
                }

                $folderIds[$currentFolderId] = true;
            }

            $childFolderIds = Folder::query()
                ->where('user_id', $folder->user_id)
                ->whereIn('parent_id', array_keys($folderIds))
                ->pluck('id')
                ->all();

            foreach ($childFolderIds as $childFolderId) {
                if (! isset($folderIds[$childFolderId])) {
                    $pendingFolderIds[] = $childFolderId;
                }
            }
        }

        return FlashcardSet::query()
            ->where('user_id', $folder->user_id)
            ->whereIn('folder_id', array_keys($folderIds))
            ->exists();
    }
}
