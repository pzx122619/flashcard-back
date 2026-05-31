<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFolders;

use App\Kernel\DTO\DTO;

readonly class FolderFiltersDTO extends DTO
{
    public function __construct(
        public ?string $name,
        public bool $parentIdProvided,
        public ?string $parentId,
    ) {
    }
}
