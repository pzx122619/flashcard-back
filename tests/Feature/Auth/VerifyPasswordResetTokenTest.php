<?php

namespace Auth;

use App\Modules\Auth\Infrastructure\Persistence\Models\PasswordReset;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class VerifyPasswordResetTokenTest extends FeatureTestCase
{
    #[Test]
    public function should_verify_password_reset_token(): void
    {
        $passwordReset = PasswordReset::factory()->create();

        $response = $this->getJson("/auth/reset-password/verify?token=$passwordReset->token");

        $response
            ->assertOk();

        $response->assertJsonFragment([
            'userName' => $passwordReset->user->name,
        ]);
    }

    #[Test]
    public function should_return_error_for_expired_token(): void
    {
        $passwordReset = PasswordReset::factory()->expired()->create();

        $response = $this->getJson("/auth/reset-password/verify?token=$passwordReset->token");

        $response
            ->assertConflict();
    }
}
