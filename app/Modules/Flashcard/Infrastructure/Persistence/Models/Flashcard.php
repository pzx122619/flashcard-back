<?php

namespace App\Modules\Flashcard\Infrastructure\Persistence\Models;

use App\Modules\Flashcard\Infrastructure\Persistence\Factories\FlashcardFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'flashcard_set_id',
    'front',
    'back',
    'front_language_code',
    'back_language_code',
])]
#[UseFactory(FlashcardFactory::class)]
class Flashcard extends Model
{
    use HasFactory;
    use HasUuids;

    protected $keyType = 'string';

    public function flashcardSet(): BelongsTo
    {
        return $this->belongsTo(FlashcardSet::class);
    }
}
