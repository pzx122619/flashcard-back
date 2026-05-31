<?php

namespace Tests\Feature\Auth;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class VerifyEmailEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_verify_user_email_for_valid_signed_link(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            name: 'auth.verification.verify',
            expiration: now()->addMinutes(60),
            parameters: [
                'id' => $user->id,
                'hash' => sha1((string) $user->email),
            ],
        );

        $response = $this->getJson($verificationUrl);

        $response
            ->assertRedirect();

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    #[Test]
    public function should_return_error_for_invalid_verification_hash(): void
    {
        $user = User::factory()->unverified()->create();

        $verificationUrl = URL::temporarySignedRoute(
            name: 'auth.verification.verify',
            expiration: now()->addMinutes(60),
            parameters: [
                'id' => $user->id,
                'hash' => sha1('wrong@example.com'),
            ],
        );

        $response = $this->getJson($verificationUrl);

        $response
            ->assertRedirect();

        $this->assertNull($user->fresh()->email_verified_at);
    }
}
