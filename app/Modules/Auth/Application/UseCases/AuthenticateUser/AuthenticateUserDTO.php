<?php

namespace App\Modules\Auth\Application\UseCases\AuthenticateUser;

use App\Modules\Auth\Domain\ValueObjects\Email;

readonly class AuthenticateUserDTO
{
    public function __construct(
        public Email $email,
        public string $password,
    ) {
    }
}
