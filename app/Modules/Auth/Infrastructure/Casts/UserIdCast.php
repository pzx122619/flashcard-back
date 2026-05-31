<?php

namespace App\Modules\Auth\Infrastructure\Casts;

use App\Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use InvalidArgumentException;

class UserIdCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes): ?UserId
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof UserId) {
            return $value;
        }

        return UserId::fromString((string) $value);
    }

    public function set($model, string $key, $value, array $attributes): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof UserId) {
            return $value->__toString();
        }

        if (is_string($value)) {
            return UserId::fromString($value)->__toString();
        }

        throw new InvalidArgumentException(sprintf(
            'The given value for %s must be a string or %s.',
            $key,
            UserId::class,
        ));
    }
}
