<?php

namespace App\Modules\Auth\Infrastructure\Casts;

use App\Modules\Auth\Domain\ValueObjects\Email;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;

final class EmailCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ?Email
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof Email) {
            return $value;
        }

        return Email::fromString((string) $value);
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof Email) {
            return $value->__toString();
        }

        if (is_string($value)) {
            return Email::fromString($value)->__toString();
        }

        throw new InvalidArgumentException(sprintf(
            'The given value for %s must be a string or %s.',
            $key,
            Email::class,
        ));
    }
}
