<?php

namespace App\Modules\Study\Domain\ValueObjects;

final readonly class LevelCounts
{
    public function __construct(
        public int $new,
        public int $unknown,
        public int $recognized,
        public int $understood,
        public int $learned,
    ) {
    }

    public function getTotalLearning(): int
    {
        return $this->new + $this->unknown + $this->recognized + $this->understood;
    }
}
