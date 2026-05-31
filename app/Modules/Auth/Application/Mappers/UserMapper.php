<?php

namespace App\Modules\Auth\Application\Mappers;

use App\Modules\Auth\Application\DTO\User\CurrentUserDTO;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;

class UserMapper
{
    public function toCurrentUserDTO(User $user): CurrentUserDTO
    {
        return new CurrentUserDTO(
            id: $user->id,
            name: $user->name,
            email: $user->email,
        );
    }
}
