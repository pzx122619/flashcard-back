<?php

declare(strict_types=1);

namespace App\Modules\Auth\Application\UseCases\RequestResetPassword;

use App\Modules\Auth\Application\Exceptions\UserDoesNotExistException;
use App\Modules\Auth\Application\Ports\SendEmailVerificationLinkInterface;
use App\Modules\Auth\Application\Ports\SendPasswordResetLinkInterface;
use App\Modules\Auth\Infrastructure\Persistence\Models\PasswordReset;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

class RequestResetPasswordService
{
    public function __construct(
        private SendEmailVerificationLinkInterface $sendEmailVerificationLink,
        private SendPasswordResetLinkInterface $sendPasswordResetLink,
    ) {
    }

    /**
     * @throws UserDoesNotExistException
     */
    public function execute(RequestResetPasswordDTO $dto): void
    {
        $user = User::query()->where('email', $dto->email)->first();

        if ($user === null) {
            throw new UserDoesNotExistException();
        }

        if ($user->hasVerifiedEmail() === false) {
            $this->sendEmailVerificationLink->send($user);
        } else {
            $passwordReset = new PasswordReset();
            $passwordReset->user_id = $user->id;
            $passwordReset->token = Str::random(60);
            $passwordReset->expires_at = CarbonImmutable::now()->addHours((int) config('auth.passwords.users.expire'));
            $passwordReset->save();
            $this->sendPasswordResetLink->send($passwordReset);
        }
    }
}
