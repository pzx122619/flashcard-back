<?php

namespace App\Modules\Flashcard\Application\Services;

use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;

final class ResolveOwnedFlashcardSetService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
    ) {
    }

    public function execute(string $flashcardSetId): ?FlashcardSet
    {
        return FlashcardSet::query()
            ->whereKey($flashcardSetId)
            ->lockForUpdate()
            ->where('user_id', (string) $this->currentUserProvider->getId())
            ->first();
    }
}
