<?php

namespace App\Modules\Study\Application\UseCases\StartStudySession;

use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use App\Modules\Study\Application\DTO\StudySession\StudySessionDTO;
use App\Modules\Study\Application\Mappers\StudySessionMapper;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

final class StartStudySessionService
{
    public function __construct(
        private CurrentUserProviderInterface $currentUserProvider,
        private StudySessionMapper $studySessionMapper,
    ) {
    }

    public function execute(StartStudySessionDTO $dto): StudySessionDTO
    {
        return DB::transaction(function () use ($dto) {
            $currentUserId = $this->currentUserProvider->getId();

            $studySession = StudySession::query()
                ->where('user_id', $currentUserId->getValue())
                ->where('flashcard_set_id', $dto->flashcardSetId)
                ->whereNull('finished_at')
                ->lockForUpdate()
                ->first();

            if ($studySession === null) {
                $studySession = new StudySession();
                $studySession->user_id = $currentUserId->getValue();
                $studySession->flashcard_set_id = $dto->flashcardSetId;
                $studySession->started_at = CarbonImmutable::now();
                $studySession->finished_at = null;
                $studySession->save();
            }

            return $this->studySessionMapper->toDTO($studySession);
        });
    }
}
