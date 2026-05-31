<?php

namespace App\Modules\Auth\Application\UseCases\GetCurrentUser;

use App\Modules\Auth\Application\DTO\User\CurrentUserDTO;
use App\Modules\Auth\Application\Mappers\UserMapper;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;

final class GetCurrentUserService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
        private UserMapper $userMapper
    ) {
    }

    public function execute(): CurrentUserDTO
    {
        $userId = $this->currentUserProvider->getId();

        $user = User::find($userId);

        return $this->userMapper->toCurrentUserDTO($user);
    }
}
