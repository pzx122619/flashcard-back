<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFlashcardSets;

use App\Kernel\DTO\ListResponse\ListResponseDTO;
use App\Kernel\DTO\ListResponse\PaginationMetaDTO;
use App\Modules\Flashcard\Application\DTO\FlashcardSet\FlashcardSetDTO;
use Illuminate\Support\Collection;

/**
 * @extends ListResponseDTO<FlashcardSetDTO>
 */
readonly class ListFlashcardSetsResponseDTO extends ListResponseDTO
{
    public function __construct(
        Collection $items,
        PaginationMetaDTO $pagination,
    ) {
        parent::__construct($items, $pagination);
    }
}
