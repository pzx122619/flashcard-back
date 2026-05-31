<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Http\Requests\ListRequest;
use App\Modules\Flashcard\Application\UseCases\ListFlashcardSets\FlashcardSetFiltersDTO;
use App\Modules\Flashcard\Application\UseCases\ListFlashcardSets\ListFlashcardSetsDTO;

class ListFlashcardSetsRequest extends ListRequest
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
            'filters.folderId' => ['sometimes','nullable','uuid'],
            'sort.by' => ['required', 'string', 'in:name,createdAt'],
        ]);
    }

    public function toDTO(): ListFlashcardSetsDTO
    {
        return new ListFlashcardSetsDTO(
            filters: new FlashcardSetFiltersDTO(
                name: $this->input('filters.name'),
                folderIdProvided: $this->exists('filters.folderId'),
                folderId: $this->input('filters.folderId') ?: null,
            ),
            pagination: $this->getPaginationDTO(),
            sort: $this->getSortDTO(),
        );
    }
}
