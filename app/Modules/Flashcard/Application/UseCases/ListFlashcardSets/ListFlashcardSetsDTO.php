<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFlashcardSets;

use App\Kernel\DTO\ListRequest\ListRequestDTO;
use App\Kernel\DTO\ListRequest\PaginationDTO;
use App\Kernel\DTO\ListRequest\SortDTO;

readonly class ListFlashcardSetsDTO extends ListRequestDTO
{
    public function __construct(
        public FlashcardSetFiltersDTO $filters,
        PaginationDTO $pagination,
        SortDTO $sort,
    ) {
        parent::__construct($pagination, $sort);
    }
}
