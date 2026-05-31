<?php

namespace App\Modules\Auth\Application\UseCases\RegisterUser;

use App\Kernel\DTO\DTO;

readonly class RegisterUserDTO extends DTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {
    }
}
