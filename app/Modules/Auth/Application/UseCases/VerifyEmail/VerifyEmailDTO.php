<?php

namespace App\Modules\Auth\Application\UseCases\VerifyEmail;

use App\Kernel\DTO\DTO;

readonly class VerifyEmailDTO extends DTO
{
    public function __construct(
        public string $userId,
        public string $hash,
    ) {
    }
}
