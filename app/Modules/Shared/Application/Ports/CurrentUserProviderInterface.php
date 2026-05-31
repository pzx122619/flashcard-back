<?php

namespace App\Modules\Shared\Application\Ports;

use App\Modules\Shared\Domain\ValueObjects\UserId;

interface CurrentUserProviderInterface
{
    public function getId(): UserId;
}
