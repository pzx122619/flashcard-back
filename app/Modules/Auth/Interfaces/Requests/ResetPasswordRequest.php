<?php

namespace App\Modules\Auth\Interfaces\Requests;

use App\Modules\Auth\Application\UseCases\ResetPassword\ResetPasswordDTO;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest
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
            'password' => ['required', 'string', 'max:255'],
        ];
    }

    public function toDTO(): ResetPasswordDTO
    {
        return new ResetPasswordDTO(
            token: $this->string('token')->value(),
            password: $this->string('password')->value(),
        );
    }
}
