<?php

namespace App\Modules\Flashcard\Application\Services;

use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;

final class DeleteFlashcardService
{
    public function execute(Flashcard $flashcard): void
    {
        $flashcard->delete();
    }
}
