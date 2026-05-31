<?php

namespace App\Modules\Flashcard\Infrastructure\Persistence\Factories;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Flashcard>
 */
class FlashcardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'flashcard_set_id' => FlashcardSet::factory()->state(fn (array $attributes): array => [
                'user_id' => $attributes['user_id'],
            ]),
            'front' => fake()->words(2, true),
            'back' => fake()->sentence(),
            'front_language_code' => 'en',
            'back_language_code' => 'pl',
        ];
    }
}
