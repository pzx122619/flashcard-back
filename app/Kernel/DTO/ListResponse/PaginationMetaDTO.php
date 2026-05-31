<?php

namespace App\Kernel\DTO\ListResponse;

use App\Kernel\DTO\SerializableDTO;

readonly class PaginationMetaDTO extends SerializableDTO
{
    public function __construct(
        public int $page,
        public int $perPage,
        public int $total,
        public int $lastPage,
    ) {
    }
}
