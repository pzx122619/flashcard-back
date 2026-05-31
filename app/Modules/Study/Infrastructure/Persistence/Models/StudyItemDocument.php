<?php

namespace App\Modules\Study\Infrastructure\Persistence\Models;

use App\Modules\Study\Domain\Enums\AnswerDirection;
use App\Modules\Study\Domain\Enums\StudyLevel;
use App\Modules\Study\Domain\Enums\TaskType;
use Carbon\CarbonImmutable;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string $id
 * @property string $study_session_id
 * @property string $user_id
 * @property string $flashcard_id
 * @property AnswerDirection $next_answer_direction
 * @property StudyLevel $study_level
 * @property TaskType $next_task_type
 * @property CarbonImmutable $next_review_at
 * @property array<int, array{review_type: string, result: string, answer_direction: string, occurred_at: string}> $reviews
 */
class StudyItemDocument extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'study_items';

    protected $fillable = [
        'study_session_id',
        'user_id',
        'flashcard_id',
        'next_answer_direction',
        'study_level',
        'next_task_type',
        'next_review_at',
        'reviews',
    ];

    protected function casts(): array
    {
        return [
            'next_answer_direction' => AnswerDirection::class,
            'study_level' => StudyLevel::class,
            'next_task_type' => TaskType::class,
            'next_review_at' => 'immutable_datetime',
            'reviews' => 'array',
        ];
    }
}
