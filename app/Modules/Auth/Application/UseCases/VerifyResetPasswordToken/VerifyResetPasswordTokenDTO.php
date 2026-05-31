<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\UseCases\VerifyResetPasswordToken;

use App\Kernel\DTO\DTO;

readonly class VerifyResetPasswordTokenDTO extends DTO
{
    public function __construct(
        public string $token
    ) {
    }
}
