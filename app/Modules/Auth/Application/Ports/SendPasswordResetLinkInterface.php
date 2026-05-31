<?php

namespace App\Modules\Auth\Application\Ports;

use App\Modules\Auth\Infrastructure\Persistence\Models\PasswordReset;

interface SendPasswordResetLinkInterface
{
    public function send(PasswordReset $passwordReset): void;
}
