<?php

namespace App\Modules\Study\Application\UseCases\FinishStudySession;

use App\Modules\Study\Application\Exceptions\StudySessionFinishedException;
use App\Modules\Study\Application\Exceptions\StudySessionNotFoundException;
use App\Modules\Study\Services\ResolveOwnedStudySessionService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

final class FinishStudySessionService
{
    public function __construct(
        private ResolveOwnedStudySessionService $resolveOwnedStudySessionService,
    ) {
    }

    public function execute(string $studySessionId): void
    {
        DB::transaction(function () use ($studySessionId) {
            $studySession = $this->resolveOwnedStudySessionService->execute($studySessionId);

            if ($studySession === null) {
                throw new StudySessionNotFoundException();
            }

            if ($studySession->finished_at !== null) {
                throw new StudySessionFinishedException();
            }

            $studySession->finished_at = CarbonImmutable::now();
            $studySession->save();
        });
    }
}
