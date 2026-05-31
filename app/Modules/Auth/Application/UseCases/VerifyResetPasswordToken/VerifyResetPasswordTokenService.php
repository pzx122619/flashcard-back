<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\UseCases\VerifyResetPasswordToken;

use App\Modules\Auth\Application\Exceptions\InvalidPasswordResetTokenException;
use App\Modules\Auth\Application\Exceptions\PasswordResetExpiredException;
use App\Modules\Auth\Infrastructure\Persistence\Models\PasswordReset;

class VerifyResetPasswordTokenService
{
    public function __construct()
    {
    }

    /**
     * @throws PasswordResetExpiredException
     * @throws InvalidPasswordResetTokenException
     */
    public function execute(VerifyResetPasswordTokenDTO $dto): PasswordResetDetailsDTO
    {
        $passwordReset = PasswordReset::query()->where('token', $dto->token)->first();

        if ($passwordReset === null) {
            throw new InvalidPasswordResetTokenException();
        } elseif ($passwordReset->isActive() === false) {
            throw new PasswordResetExpiredException();
        }

        return new PasswordResetDetailsDTO(
            userName: $passwordReset->user->name
        );
    }
}
