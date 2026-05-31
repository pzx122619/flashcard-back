<?php

namespace App\Modules\Shared\Domain\ValueObjects;

use App\Kernel\ValueObjects\ValueObject;
use InvalidArgumentException;
use Ramsey\Uuid\Uuid as RamseyUuid;

abstract class Uuid extends ValueObject
{
    final protected function __construct(
        protected string $value,
    ) {
        if (! RamseyUuid::isValid($value)) {
            throw new InvalidArgumentException(sprintf(
                'Invalid UUID given for %s.',
                static::class,
            ));
        }
    }

    public static function generate(): static
    {
        return new static(RamseyUuid::uuid4()->toString());
    }

    final public static function fromString(string $value): static
    {
        return new static($value);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    final public function equals(self $other): bool
    {
        return static::class === $other::class
            && $this->value === $other->value;
    }

    final public function __toString(): string
    {
        return $this->getValue();
    }
}
