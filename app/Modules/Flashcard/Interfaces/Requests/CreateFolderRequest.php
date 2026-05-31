<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Modules\Flashcard\Application\UseCases\CreateFolder\CreateFolderDTO;
use Illuminate\Foundation\Http\FormRequest;

class CreateFolderRequest extends FormRequest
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

    public function toDTO(): CreateFolderDTO
    {
        return new CreateFolderDTO(
            name: $this->string('name')->value(),
            parentId: $this->filled('parentId')
                ? $this->string('parentId')->value()
                : null,
        );
    }
}
