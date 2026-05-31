<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFolders;

use App\Kernel\DTO\ListRequest\ListRequestDTO;
use App\Kernel\DTO\ListRequest\PaginationDTO;
use App\Kernel\DTO\ListRequest\SortDTO;

readonly class ListFoldersDTO extends ListRequestDTO
{
    public function __construct(
        public FolderFiltersDTO $filters,
        PaginationDTO $pagination,
        SortDTO $sort,
    ) {
        parent::__construct($pagination, $sort);
    }
}
