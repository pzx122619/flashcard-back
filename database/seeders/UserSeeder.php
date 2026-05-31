<?php

namespace Database\Seeders;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'User',
            'email' => 'user@mail.pl',
            'password' => bcrypt(config('seeders.user_password')),
        ]);
    }
}
