<?php

namespace App\Modules\Study\Services;

use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;

class ResolveOwnedStudySessionService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
    ) {
    }

    public function execute(string $studySessionId): ?StudySession
    {
        return StudySession::query()
            ->whereKey($studySessionId)
            ->where('user_id', (string) $this->currentUserProvider->getId())
            ->lockForUpdate()
            ->first();
    }
}
