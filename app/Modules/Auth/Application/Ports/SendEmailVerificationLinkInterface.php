<?php

namespace App\Modules\Auth\Application\Ports;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;

interface SendEmailVerificationLinkInterface
{
    public function send(User $user): void;
}
