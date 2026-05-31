<?php

namespace Tests\Feature\Auth;

use App\Modules\Auth\Infrastructure\Mail\VerifyEmailMail;
use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class RegisterEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_register_user_and_send_verification_email(): void
    {
        Mail::fake();

        $response = $this->postJson('/auth/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response
            ->assertCreated();

        $user = User::query()->where('email', 'john@example.com')->first();

        $this->assertInstanceOf(User::class, $user);
        $this->assertNull($user->email_verified_at);

        Mail::assertQueued(VerifyEmailMail::class, function (VerifyEmailMail $mail) use ($user): bool {
            return $mail->hasTo('john@example.com');
        });
    }

    #[Test]
    public function should_return_validation_error_for_duplicate_email(): void
    {
        User::factory()->create([
            'email' => 'john@example.com',
        ]);

        $response = $this->postJson('/auth/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        $response->assertConflict();
    }
}
