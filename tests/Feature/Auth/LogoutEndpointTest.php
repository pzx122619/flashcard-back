<?php

namespace Tests\Feature\Auth;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class LogoutEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_logout_user_and_deny_next_request(): void
    {
        $userPassword = 'password';
        $user = User::factory()->create([
            'password' => bcrypt($userPassword),
        ]);

        $response = $this->postJson('/auth/login', [
            'email' => (string) $user->email,
            'password' => $userPassword,
        ]);
        $response->assertNoContent();

        $response = $this
            ->postJson('/auth/logout');

        $response->assertNoContent();

        $this->getJson('/api/me')->assertUnauthorized();
    }

    #[Test]
    public function should_deny_request_without_session(): void
    {
        $response = $this->postJson('/auth/logout');

        $response->assertUnauthorized();
    }
}
