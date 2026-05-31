<?php

namespace App\Modules\Study\Infrastructure\Persistence\Factories;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Study\Infrastructure\Persistence\Models\StudySession;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudySession>
 */
class StudySessionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'flashcard_set_id' => fake()->uuid(),
            'started_at' => CarbonImmutable::now(),
            'finished_at' => null,
        ];
    }
}
