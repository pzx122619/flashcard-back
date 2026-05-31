<?php

namespace App\Modules\Auth\Interfaces\Requests;

use App\Modules\Auth\Application\UseCases\AuthenticateUser\AuthenticateUserDTO;
use App\Modules\Auth\Domain\ValueObjects\Email;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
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
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function toDTO(): AuthenticateUserDTO
    {
        return new AuthenticateUserDTO(
            email: Email::fromString($this->string('email')->value()),
            password: $this->string('password')->value(),
        );
    }
}
