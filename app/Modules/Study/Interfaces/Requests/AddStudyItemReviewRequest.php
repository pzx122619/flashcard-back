<?php

namespace App\Modules\Study\Interfaces\Requests;

use App\Modules\Study\Application\UseCases\AddStudyItemReview\AddStudyItemReviewDTO;
use App\Modules\Study\Domain\Enums\ReviewResult;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddStudyItemReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'result' => [
                'required',
                'string',
                Rule::in(array_map(static fn (ReviewResult $result): string => $result->value, ReviewResult::cases())),
            ],
        ];
    }

    public function toDTO(): AddStudyItemReviewDTO
    {
        return new AddStudyItemReviewDTO(
            studyItemId: $this->route('id'),
            result: ReviewResult::from($this->string('result')->value()),
        );
    }
}
