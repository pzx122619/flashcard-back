<?php

namespace App\Modules\Auth\Infrastructure\Persistence\Models;

use App\Modules\Auth\Infrastructure\Casts\EmailCast;
use App\Modules\Auth\Infrastructure\Persistence\Factories\UserFactory;
use App\Modules\Shared\Domain\ValueObjects\UserId;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'email_verified_at'])]
#[Hidden(['password'])]
#[UseFactory(UserFactory::class)]
class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;

    use HasUuids;

    protected $keyType = 'string';

    public function getId(): UserId
    {
        return UserId::fromString($this->id);
    }

    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }

    protected function casts(): array
    {
        return [
            'email' => EmailCast::class,
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
        ];
    }
}
