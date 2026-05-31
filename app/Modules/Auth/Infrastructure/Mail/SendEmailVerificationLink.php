<?php

namespace App\Modules\Auth\Infrastructure\Mail;

use App\Modules\Auth\Application\Ports\SendEmailVerificationLinkInterface;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

final class SendEmailVerificationLink implements SendEmailVerificationLinkInterface
{
    public function send(User $user): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            name: 'auth.verification.verify',
            expiration: now()->addMinutes((int) config('auth.email_verification.expire', 60)),
            parameters: [
                'id' => $user->id,
                'hash' => sha1((string) $user->email),
            ],
        );

        Mail::to((string) $user->email)
            ->send(new VerifyEmailMail(
                userName: $user->name,
                verificationUrl: $verificationUrl,
            ));
    }
}
