<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Modules\Flashcard\Application\UseCases\UpdateFolder\UpdateFolderDTO;
use Illuminate\Foundation\Http\FormRequest;

class UpdateFolderRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:255'],
            'parentId' => ['nullable', 'uuid'],
        ];
    }

    public function toDTO(): UpdateFolderDTO
    {
        return new UpdateFolderDTO(
            name: $this->string('name')->value(),
            parentId: $this->filled('parentId')
                ? $this->string('parentId')->value()
                : null,
        );
    }
}
