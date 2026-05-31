<?php

namespace App\Kernel\DTO\ListRequest;

use App\Kernel\DTO\DTO;

abstract readonly class ListRequestDTO extends DTO
{
    public function __construct(
        public PaginationDTO $pagination,
        public SortDTO $sort,
    ) {
    }
}
