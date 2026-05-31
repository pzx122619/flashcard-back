<?php

namespace App\Modules\Study\Application\UseCases\GetNextStudyTaskBatch;

use App\Modules\Study\Application\DTO\Tasks\StudyTaskDTO;
use App\Kernel\DTO\SerializableDTO;
use Illuminate\Support\Collection;

readonly class StudyTaskBatchDTO extends SerializableDTO
{
    /**
     * @param Collection<array-key, StudyTaskDTO> $tasks
     */
    public function __construct(
        public Collection $tasks
    ) {
    }
}
