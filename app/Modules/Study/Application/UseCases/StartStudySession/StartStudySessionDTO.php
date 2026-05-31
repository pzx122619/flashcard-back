<?php

namespace App\Modules\Study\Application\UseCases\StartStudySession;

use App\Kernel\DTO\DTO;

readonly class StartStudySessionDTO extends DTO
{
    public function __construct(
        public string $flashcardSetId,
    ) {
    }
}
