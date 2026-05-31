<?php

namespace App\Modules\Flashcard\Application\Services;

use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;

final class ResolveOwnedFlashcardService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
    ) {
    }

    public function execute(string $flashcardId): ?Flashcard
    {
        return Flashcard::query()
            ->whereKey($flashcardId)
            ->where('user_id', (string) $this->currentUserProvider->getId())
            ->first();
    }
}
