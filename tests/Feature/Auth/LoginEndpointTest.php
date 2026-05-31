<?php

namespace Tests\Feature\Auth;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Tests\Feature\FeatureTestCase;

class LoginEndpointTest extends FeatureTestCase
{
    public function test_login_returns_no_content_for_valid_credentials(): void
    {
        $userPassword = 'password';
        $user = User::factory()->create([
            'password' => bcrypt($userPassword),
        ]);

        $response = $this->startSession()->post('/auth/login', [
            'email' => (string) $user->email,
            'password' => $userPassword,
        ]);

        $response->assertNoContent();
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_returns_error_for_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/auth/login', [
            'email' => (string) $user->email,
            'password' => 'wrong-password',
        ]);

        $response
            ->assertBadRequest()
            ->assertExactJson([
                'message' => __('auth.User not found'),
            ]);

        $this->assertGuest();
    }

    public function test_login_returns_forbidden_for_unverified_user(): void
    {
        $user = User::factory()->unverified()->create([
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/auth/login', [
            'email' => (string) $user->email,
            'password' => 'password',
        ]);

        $response
            ->assertForbidden()
            ->assertExactJson([
                'message' => __('auth.Email is not verified'),
            ]);

        $this->assertGuest();
    }
}
