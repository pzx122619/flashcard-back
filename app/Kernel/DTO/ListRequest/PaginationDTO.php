<?php

namespace App\Kernel\DTO\ListRequest;

use App\Kernel\DTO\DTO;

readonly class PaginationDTO extends DTO
{
    public function __construct(
        public int $page,
        public int $perPage,
    ) {
    }
}
