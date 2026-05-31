<?php

namespace App\Modules\Auth\Interfaces\Requests;

use App\Modules\Auth\Application\UseCases\RequestResetPassword\RequestResetPasswordDTO;
use Illuminate\Foundation\Http\FormRequest;

class RequestResetPasswordRequest extends FormRequest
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
            'email' => ['required', 'email', 'max:255'],
        ];
    }

    public function toDTO(): RequestResetPasswordDTO
    {
        return new RequestResetPasswordDTO(
            email: $this->string('email')->value(),
        );
    }
}
