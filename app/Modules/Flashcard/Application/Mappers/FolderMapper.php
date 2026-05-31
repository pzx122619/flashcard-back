<?php

namespace App\Modules\Flashcard\Application\Mappers;

use App\Modules\Flashcard\Application\DTO\Folder\FolderDTO;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;

final class FolderMapper
{
    public function toDTO(Folder $folder): FolderDTO
    {
        return new FolderDTO(
            id: $folder->id,
            name: $folder->name,
            parentId: $folder->parent_id,
        );
    }
}
