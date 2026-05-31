<?php

namespace App\Modules\Auth\Application\UseCases\AuthenticateUser;

use App\Modules\Auth\Application\Exceptions\EmailNotVerifiedException;
use App\Modules\Auth\Application\Exceptions\InvalidCredentialsException;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class AuthenticateUserService
{
    /**
     * @throws ValidationException
     * @throws InvalidCredentialsException
     * @throws EmailNotVerifiedException
     */
    public function execute(AuthenticateUserDTO $dto): User
    {
        $user = User::query()
            ->where('email', $dto->email)
            ->first();

        if (! $user) {
            throw new InvalidCredentialsException();
        }

        if (Hash::check($dto->password, $user->password) === false) {
            throw new InvalidCredentialsException();
        }

        if (! $user->hasVerifiedEmail()) {
            throw new EmailNotVerifiedException();
        }

        return $user;
    }
}
