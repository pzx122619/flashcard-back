<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\UseCases\ResetPassword;

use App\Modules\Auth\Application\Exceptions\InvalidPasswordResetTokenException;
use App\Modules\Auth\Application\Exceptions\PasswordResetExpiredException;
use App\Modules\Auth\Infrastructure\Persistence\Models\PasswordReset;

class ResetPasswordService
{
    public function __construct()
    {
    }

    /**
     * @throws PasswordResetExpiredException
     * @throws InvalidPasswordResetTokenException
     */
    public function execute(ResetPasswordDTO $dto): void
    {
        $passwordReset = PasswordReset::query()->where('token', $dto->token)->first();

        if ($passwordReset === null) {
            throw new InvalidPasswordResetTokenException();
        } elseif ($passwordReset->isActive() === false) {
            throw new PasswordResetExpiredException();
        }


        $user = $passwordReset->user;
        $user->password = $dto->password;
        $user->save();
        $passwordReset->used = true;
        $passwordReset->save();
    }
}
