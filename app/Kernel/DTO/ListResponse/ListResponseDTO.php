<?php

namespace App\Kernel\DTO\ListResponse;

use App\Kernel\DTO\SerializableDTO;
use Illuminate\Support\Collection;

/**
 * @template TData of SerializableDTO
 */
abstract readonly class ListResponseDTO extends SerializableDTO
{
    /**
     * @param Collection<array-key, TData> $items
     */
    public function __construct(
        public Collection $items,
        public PaginationMetaDTO $pagination,
    ) {
    }
}
