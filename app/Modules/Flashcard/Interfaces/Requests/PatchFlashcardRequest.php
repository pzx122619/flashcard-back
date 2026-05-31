<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Modules\Flashcard\Application\UseCases\PatchFlashcard\PatchFlashcardDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PatchFlashcardRequest extends FormRequest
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
            'front' => ['sometimes', 'nullable', 'string', 'max:255'],
            'back' => ['sometimes', 'nullable', 'string', 'max:255'],
            'frontLanguageCode' => ['sometimes', 'required', 'string', 'max:10'],
            'backLanguageCode' => ['sometimes', 'required', 'string', 'max:10'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $this->hasAny(['front', 'back', 'frontLanguageCode', 'backLanguageCode'])) {
                    $validator->errors()->add('payload', 'At least one updatable field is required.');
                }
            },
        ];
    }

    public function toDTO(): PatchFlashcardDTO
    {
        return new PatchFlashcardDTO(
            front: $this->has('front') ? $this->string('front')->value() : null,
            back: $this->has('back') ? $this->string('back')->value() : null,
            frontLanguageCode: $this->has('frontLanguageCode') ? $this->string('frontLanguageCode')->value() : null,
            backLanguageCode: $this->has('backLanguageCode') ? $this->string('backLanguageCode')->value() : null,
        );
    }
}
