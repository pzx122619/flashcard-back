<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\UseCases\ResetPassword;

use App\Kernel\DTO\DTO;

readonly class ResetPasswordDTO extends DTO
{
    public function __construct(
        public string $token,
        public string $password
    ) {
    }
}
