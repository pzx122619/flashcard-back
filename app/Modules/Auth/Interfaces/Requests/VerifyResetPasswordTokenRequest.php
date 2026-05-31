<?php

namespace App\Modules\Auth\Interfaces\Requests;

use App\Modules\Auth\Application\UseCases\VerifyResetPasswordToken\VerifyResetPasswordTokenDTO;
use Illuminate\Foundation\Http\FormRequest;

class VerifyResetPasswordTokenRequest extends FormRequest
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
            'token' => ['required', 'string', 'max:255'],
        ];
    }

    public function toDTO(): VerifyResetPasswordTokenDTO
    {
        return new VerifyResetPasswordTokenDTO(
            token: $this->string('token')->value(),
        );
    }
}
