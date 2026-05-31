<?php

namespace App\Modules\Flashcard\Infrastructure\Persistence\Models;

use App\Modules\Flashcard\Infrastructure\Persistence\Factories\FlashcardSetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'folder_id', 'name', 'front_language_code', 'back_language_code'])]
#[UseFactory(FlashcardSetFactory::class)]
class FlashcardSet extends Model
{
    use HasFactory;
    use HasUuids;

    protected $keyType = 'string';

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class);
    }

    /**
     * @return HasMany<Flashcard, $this>
     */
    public function flashcards(): HasMany
    {
        return $this->hasMany(Flashcard::class);
    }
}
