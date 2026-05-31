<?php

namespace App\Modules\Flashcard\Application\UseCases\CreateFolder;

use App\Kernel\DTO\DTO;

readonly class CreateFolderDTO extends DTO
{
    public function __construct(
        public string $name,
        public ?string $parentId,
    ) {
    }
}
