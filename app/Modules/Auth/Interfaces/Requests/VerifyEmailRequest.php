<?php

namespace App\Modules\Auth\Interfaces\Requests;

use App\Modules\Auth\Application\UseCases\VerifyEmail\VerifyEmailDTO;
use Illuminate\Foundation\Http\FormRequest;

class VerifyEmailRequest extends FormRequest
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
            'id' => ['required', 'uuid'],
            'hash' => ['required', 'string'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'id' => $this->route('id'),
            'hash' => $this->route('hash'),
        ]);
    }

    public function toDTO(): VerifyEmailDTO
    {
        return new VerifyEmailDTO(
            userId: (string) $this->route('id'),
            hash: (string) $this->route('hash'),
        );
    }
}
