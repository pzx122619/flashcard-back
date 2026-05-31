<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFolders;

use App\Kernel\DTO\ListResponse\ListResponseDTO;
use App\Kernel\DTO\ListResponse\PaginationMetaDTO;
use App\Modules\Flashcard\Application\DTO\Folder\FolderDTO;
use Illuminate\Support\Collection;

/**
 * @extends ListResponseDTO<FolderDTO>
 */
readonly class ListFoldersResponseDTO extends ListResponseDTO
{
    public function __construct(
        Collection $items,
        PaginationMetaDTO $pagination,
    ) {
        parent::__construct($items, $pagination);
    }
}
