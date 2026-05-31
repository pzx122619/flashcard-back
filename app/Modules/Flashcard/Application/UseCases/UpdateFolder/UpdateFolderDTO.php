<?php

namespace App\Modules\Flashcard\Application\UseCases\UpdateFolder;

use App\Kernel\DTO\DTO;

readonly class UpdateFolderDTO extends DTO
{
    public function __construct(
        public string $name,
        public ?string $parentId,
    ) {
    }
}
