<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\UseCases\VerifyResetPasswordToken;

use App\Kernel\DTO\SerializableDTO;

readonly class PasswordResetDetailsDTO extends SerializableDTO
{
    public function __construct(
        public string $userName,
    ) {
    }
}
