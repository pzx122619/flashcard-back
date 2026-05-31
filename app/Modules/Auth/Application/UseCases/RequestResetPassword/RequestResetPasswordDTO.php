<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\UseCases\RequestResetPassword;

use App\Kernel\DTO\DTO;

readonly class RequestResetPasswordDTO extends DTO
{
    public function __construct(
        public string $email,
    ) {
    }
}
