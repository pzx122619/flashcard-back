<?php

namespace App\Modules\Auth\Infrastructure\Authentication;

use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use App\Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Support\Facades\Auth;

final class CurrentUserProvider implements CurrentUserProviderInterface
{
    public function getId(): UserId
    {
        return Auth::user()->getId();
    }
}
