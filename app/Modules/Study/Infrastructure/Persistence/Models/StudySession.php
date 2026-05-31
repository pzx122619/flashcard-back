<?php

namespace App\Modules\Study\Infrastructure\Persistence\Models;

use App\Modules\Study\Infrastructure\Persistence\Factories\StudySessionFactory;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string $user_id
 * @property string $flashcard_set_id
 * @property CarbonImmutable $started_at
 * @property CarbonImmutable|null $finished_at
 */
#[Fillable(['user_id', 'flashcard_set_id', 'started_at', 'finished_at'])]
#[UseFactory(StudySessionFactory::class)]
class StudySession extends Model
{
    use HasFactory;
    use HasUuids;

    protected $keyType = 'string';

    protected function casts(): array
    {
        return [
            'started_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
        ];
    }
}
