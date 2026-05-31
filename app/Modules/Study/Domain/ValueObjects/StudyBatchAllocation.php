<?php

namespace App\Modules\Study\Domain\ValueObjects;

final readonly class StudyBatchAllocation
{
    public function __construct(
        public int $unknown,
        public int $recognized,
        public int $understood,
    ) {
    }

    public function total(): int
    {
        return $this->unknown + $this->recognized + $this->understood;
    }
}
