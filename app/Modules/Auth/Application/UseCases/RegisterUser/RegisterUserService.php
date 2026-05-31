<?php

namespace App\Modules\Auth\Application\UseCases\RegisterUser;

use App\Modules\Auth\Application\Exceptions\EmailAlreadyExistsException;
use App\Modules\Auth\Application\Ports\SendEmailVerificationLinkInterface;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;

final class RegisterUserService
{
    public function __construct(
        private SendEmailVerificationLinkInterface $sendEmailVerificationLink,
    ) {
    }

    /**
     * @throws EmailAlreadyExistsException
     */
    public function execute(RegisterUserDTO $dto): User
    {
        $user = User::query()->where('email', $dto->email)->first();
        if ($user !== null) {
            throw new EmailAlreadyExistsException();
        }

        $user = new User();
        $user->name = $dto->name;
        $user->email = $dto->email;
        $user->password = $dto->password;
        $user->email_verified_at = null;
        $user->save();

        $this->sendEmailVerificationLink->send($user);

        return $user;
    }
}
