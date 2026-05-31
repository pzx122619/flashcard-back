<?php

namespace App\Modules\Auth\Infrastructure\Mail;

use App\Modules\Auth\Application\Ports\SendPasswordResetLinkInterface;
use App\Modules\Auth\Infrastructure\Persistence\Models\PasswordReset;
use Illuminate\Support\Facades\Mail;

final class SendPasswordResetLink implements SendPasswordResetLinkInterface
{
    public function send(PasswordReset $passwordReset): void
    {
        $verificationUrl = config('app.frontend_url') . '/reset-password/' . $passwordReset->token;

        Mail::to((string) $passwordReset->user->email)
            ->send(new PasswordResetMail(
                userName: $passwordReset->user->name,
                verificationUrl: $verificationUrl,
            ));
    }
}
