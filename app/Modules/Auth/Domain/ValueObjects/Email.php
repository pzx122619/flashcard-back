<?php

namespace App\Modules\Auth\Domain\ValueObjects;

use App\Kernel\ValueObjects\ValueObject;
use InvalidArgumentException;

final class Email extends ValueObject
{
    private function __construct(
        private string $value
    ) {
    }

    public static function fromString(string $email): self
    {
        $email = trim($email);

        if ($email === '') {
            throw new InvalidArgumentException('Email cannot be empty.');
        }

        $email = mb_strtolower($email);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email format.');
        }

        return new self($email);
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->getValue();
    }
}
