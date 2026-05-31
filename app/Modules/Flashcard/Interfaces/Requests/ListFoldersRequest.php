<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Http\Requests\ListRequest;
use App\Modules\Flashcard\Application\UseCases\ListFolders\FolderFiltersDTO;
use App\Modules\Flashcard\Application\UseCases\ListFolders\ListFoldersDTO;

class ListFoldersRequest extends ListRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'filters' => ['sometimes', 'array'],
            'filters.name' => ['sometimes', 'string'],
            'filters.parentId' => ['sometimes', 'nullable', 'uuid'],
            'sort.by' => ['required', 'string', 'in:name,createdAt'],
        ]);
    }

    public function toDTO(): ListFoldersDTO
    {
        return new ListFoldersDTO(
            filters: new FolderFiltersDTO(
                name: $this->input('filters.name'),
                parentIdProvided: $this->exists('filters.parentId'),
                parentId: $this->input('filters.parentId'),
            ),
            pagination: $this->getPaginationDTO(),
            sort: $this->getSortDTO(),
        );
    }
}
