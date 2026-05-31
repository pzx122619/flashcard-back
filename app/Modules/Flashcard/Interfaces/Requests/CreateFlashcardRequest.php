<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Modules\Flashcard\Application\UseCases\CreateFlashcard\CreateFlashcardDTO;
use Illuminate\Foundation\Http\FormRequest;

class CreateFlashcardRequest extends FormRequest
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
            'front' => ['nullable', 'string', 'max:255'],
            'back' => ['nullable', 'string', 'max:255'],
            'frontLanguageCode' => ['required', 'string', 'max:10'],
            'backLanguageCode' => ['required', 'string', 'max:10'],
        ];
    }

    public function toDTO(string $flashcardSetId): CreateFlashcardDTO
    {
        return new CreateFlashcardDTO(
            flashcardSetId: $flashcardSetId,
            front: $this->string('front')->value() ?: '',
            back: $this->string('back')->value() ?: '',
            frontLanguageCode: $this->string('frontLanguageCode')->value(),
            backLanguageCode: $this->string('backLanguageCode')->value(),
        );
    }
}
