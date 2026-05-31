<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Modules\Flashcard\Application\UseCases\CreateFlashcardSet\CreateFlashcardSetDTO;
use Illuminate\Foundation\Http\FormRequest;

class CreateFlashcardSetRequest extends FormRequest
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
            'folderId' => ['nullable', 'uuid'],
            'frontLanguageCode' => ['required', 'string', 'max:10'],
            'backLanguageCode' => ['required', 'string', 'max:10'],
        ];
    }

    public function toDTO(): CreateFlashcardSetDTO
    {
        return new CreateFlashcardSetDTO(
            name: $this->string('name')->value(),
            folderId: $this->string('folderId')->value() ?: null,
            frontLanguageCode: $this->string('frontLanguageCode')->value(),
            backLanguageCode: $this->string('backLanguageCode')->value(),
        );
    }
}
