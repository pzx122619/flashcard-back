<?php

namespace App\Modules\Auth\Application\DTO\User;

use App\Kernel\DTO\SerializableDTO;

readonly class CurrentUserDTO extends SerializableDTO
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
    ) {
    }
}
