<?php

namespace App\Modules\Study\Interfaces\Requests;

use App\Modules\Study\Application\UseCases\StartStudySession\StartStudySessionDTO;
use Illuminate\Foundation\Http\FormRequest;

class StartStudySessionRequest extends FormRequest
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
            'flashcardSetId' => ['required', 'uuid'],
        ];
    }

    public function toDTO(): StartStudySessionDTO
    {
        return new StartStudySessionDTO(
            flashcardSetId: $this->string('flashcardSetId')->value(),
        );
    }
}
