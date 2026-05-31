<?php

namespace App\Modules\Flashcard\Infrastructure\Persistence\Factories;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FlashcardSet>
 */
class FlashcardSetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'folder_id' => Folder::factory()->state(fn (array $attributes): array => [
                'user_id' => $attributes['user_id'],
            ]),
            'name' => fake()->unique()->words(2, true),
            'front_language_code' => 'en',
            'back_language_code' => 'pl',
        ];
    }
}
