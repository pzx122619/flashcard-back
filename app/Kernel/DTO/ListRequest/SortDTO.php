<?php

namespace App\Kernel\DTO\ListRequest;

use App\Kernel\DTO\DTO;
use App\Kernel\Enums\SortDirectionEnum;

readonly class SortDTO extends DTO
{
    public function __construct(
        public string $by,
        public SortDirectionEnum $direction,
    ) {
    }
}
