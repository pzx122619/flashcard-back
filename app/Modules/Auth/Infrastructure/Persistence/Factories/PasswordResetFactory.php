<?php

namespace App\Modules\Auth\Infrastructure\Persistence\Factories;

use App\Modules\Auth\Infrastructure\Persistence\Models\PasswordReset;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PasswordReset>
 */
class PasswordResetFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'token' => fake()->unique()->uuid(),
            'expires_at' => now()->addHour(),
            'used' => false
        ];
    }

    public function expired(): static
    {
        return $this->state(fn (): array => [
            'expires_at' => now()->subSecond(),
        ]);
    }
}
