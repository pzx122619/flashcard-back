<?php

namespace App\Modules\Auth\Application\UseCases\VerifyEmail;

use App\Modules\Auth\Application\Exceptions\InvalidEmailVerificationLinkException;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;

final class VerifyEmailService
{
    /**
     * @throws InvalidEmailVerificationLinkException
     */
    public function execute(VerifyEmailDTO $dto): void
    {
        $user = User::query()->find($dto->userId);

        if ($user === null) {
            throw new InvalidEmailVerificationLinkException();
        }

        if (! hash_equals(sha1((string) $user->email), $dto->hash)) {
            throw new InvalidEmailVerificationLinkException();
        }

        if ($user->hasVerifiedEmail()) {
            return;
        }

        $user->markEmailAsVerified();
    }
}
