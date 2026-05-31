<?php

namespace App\Modules\Flashcard\Application\DTO\Folder;

use App\Kernel\DTO\SerializableDTO;

readonly class FolderDTO extends SerializableDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public ?string $parentId,
    ) {
    }
}
