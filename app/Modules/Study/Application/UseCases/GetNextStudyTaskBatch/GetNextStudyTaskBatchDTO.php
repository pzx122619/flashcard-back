<?php

namespace App\Modules\Study\Application\UseCases\GetNextStudyTaskBatch;

class GetNextStudyTaskBatchDTO
{
    public function __construct(
        public string $studySessionId,
    ) {
    }
}
