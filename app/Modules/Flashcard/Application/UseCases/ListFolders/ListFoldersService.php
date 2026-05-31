<?php

namespace App\Modules\Flashcard\Application\UseCases\ListFolders;

use App\Kernel\DTO\ListResponse\PaginationMetaDTO;
use App\Modules\Flashcard\Application\DTO\Folder\FolderDTO;
use App\Modules\Flashcard\Application\Mappers\FolderMapper;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

final class ListFoldersService
{
    private const SORT_COLUMN_MAP = [
        'name' => 'name',
        'createdAt' => 'created_at',
    ];

    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
        private FolderMapper $folderMapper,
    ) {
    }

    public function execute(ListFoldersDTO $dto): ListFoldersResponseDTO
    {
        $paginator = Folder::query()
            ->where('user_id', (string) $this->currentUserProvider->getId())
            ->when($dto->filters->name !== null, function (Builder $query) use ($dto): void {
                $query->where('name', 'like', '%' . $dto->filters->name . '%');
            })
            ->when($dto->filters->parentIdProvided, function (Builder $query) use ($dto): void {
                if ($dto->filters->parentId === null) {
                    $query->whereNull('parent_id');
                } else {
                    $query->where('parent_id', $dto->filters->parentId);
                }
            })
            ->orderBy(self::SORT_COLUMN_MAP[$dto->sort->by], $dto->sort->direction->value)
            ->paginate(
                perPage: $dto->pagination->perPage,
                page: $dto->pagination->page,
            );

        return new ListFoldersResponseDTO(
            items: new Collection(array_map(
                fn (Folder $folder): FolderDTO => $this->folderMapper->toDTO($folder),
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
