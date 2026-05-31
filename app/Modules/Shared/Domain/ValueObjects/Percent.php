<?php

namespace App\Modules\Shared\Domain\ValueObjects;

class Percent
{
    public function __construct(
        public int $value,
    ) {
    }

    public static function create(int $value): self
    {
        return new self($value);
    }
    public function getMultiplier(): float
    {
        return $this->value / 100;
    }
}
