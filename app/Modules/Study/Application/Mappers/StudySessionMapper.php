<?php

namespace App\Modules\Study\Application\Mappers;

use App\Modules\Study\Application\DTO\StudySession\StudySessionDTO;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;

final class StudySessionMapper
{
    public function toDTO(StudySession $studySession): StudySessionDTO
    {
        return new StudySessionDTO(
            id: $studySession->id,
            userId: $studySession->user_id,
            flashcardSetId: $studySession->flashcard_set_id,
            startedAt: $studySession->started_at,
            finishedAt: $studySession->finished_at,
        );
    }
}
