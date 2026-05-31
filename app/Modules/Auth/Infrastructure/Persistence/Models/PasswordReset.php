<?php

declare(strict_types=1);

namespace App\Modules\Auth\Infrastructure\Persistence\Models;

use App\Modules\Auth\Infrastructure\Persistence\Factories\PasswordResetFactory;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property CarbonImmutable $expires_at
 */
#[Fillable(['user_id', 'expires_at', 'used', 'token'])]
#[UseFactory(PasswordResetFactory::class)]
class PasswordReset extends Model
{
    use HasFactory;

    public $primaryKey = 'token';
    public $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;
    protected $attributes = [
        'used' => false,
    ];
    protected function casts(): array
    {
        return [
            'expires_at' => 'immutable_datetime',
            'used' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    public function isActive(): bool
    {
        return !$this->used && $this->expires_at > now();
    }
}
