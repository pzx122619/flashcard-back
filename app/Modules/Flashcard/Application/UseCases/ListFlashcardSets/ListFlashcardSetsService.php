<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFlashcardSets;

use App\Kernel\DTO\ListResponse\PaginationMetaDTO;
use App\Modules\Flashcard\Application\DTO\FlashcardSet\FlashcardSetDTO;
use App\Modules\Flashcard\Application\Mappers\FlashcardSetMapper;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class ListFlashcardSetsService
{
    private const SORT_COLUMN_MAP = [
        'name' => 'name',
        'createdAt' => 'created_at',
    ];

    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
        private FlashcardSetMapper $flashcardSetMapper,
    ) {
    }

    public function execute(ListFlashcardSetsDTO $dto): ListFlashcardSetsResponseDTO
    {
        $paginator = FlashcardSet::query()
            ->where('user_id', (string) $this->currentUserProvider->getId())
            ->when($dto->filters->name !== null, function (Builder $query) use ($dto): void {
                $query->where('name', 'like', '%' . $dto->filters->name . '%');
            })
            ->when($dto->filters->folderIdProvided, function (Builder $query) use ($dto): void {
                if ($dto->filters->folderId !== null) {
                    $query->where('folder_id', $dto->filters->folderId);
                } else {
                    $query->whereNull('folder_id');
                }
            })
            ->orderBy(self::SORT_COLUMN_MAP[$dto->sort->by], $dto->sort->direction->value)
            ->paginate(
                perPage: $dto->pagination->perPage,
                page: $dto->pagination->page,
            );

        return new ListFlashcardSetsResponseDTO(
            items: new Collection(array_map(
                fn (FlashcardSet $flashcardSet): FlashcardSetDTO => $this->flashcardSetMapper->toDTO($flashcardSet),
                $paginator->items(),
            )),
            pagination: new PaginationMetaDTO(
                page: $paginator->currentPage(),
                perPage: $paginator->perPage(),
                total: $paginator->total(),
                lastPage: $paginator->lastPage(),
            ),
        );
    }
}
