<?php

namespace App\Modules\Flashcard\Interfaces\Requests;

use App\Modules\Flashcard\Application\UseCases\PatchFlashcardSet\PatchFlashcardSetDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class PatchFlashcardSetRequest extends FormRequest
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
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'folderId' => ['sometimes', 'nullable', 'uuid'],
            'frontLanguageCode' => ['sometimes', 'required', 'string', 'max:10'],
            'backLanguageCode' => ['sometimes', 'required', 'string', 'max:10'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (
                    ! $this->exists('name')
                    && ! $this->exists('folderId')
                    && ! $this->exists('frontLanguageCode')
                    && ! $this->exists('backLanguageCode')
                ) {
                    $validator->errors()->add('payload', 'At least one updatable field is required.');
                }
            },
        ];
    }

    public function toDTO(): PatchFlashcardSetDTO
    {
        return new PatchFlashcardSetDTO(
            name: $this->exists('name') ? $this->string('name')->value() : null,
            folderIdProvided: $this->exists('folderId'),
            folderId: $this->input('folderId'),
            frontLanguageCode: $this->exists('frontLanguageCode') ? $this->string('frontLanguageCode')->value() : null,
            backLanguageCode: $this->exists('backLanguageCode') ? $this->string('backLanguageCode')->value() : null,
        );
    }
}
