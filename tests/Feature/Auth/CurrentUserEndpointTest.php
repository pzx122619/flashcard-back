<?php

namespace Tests\Feature\Auth;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Tests\Feature\FeatureTestCase;

class CurrentUserEndpointTest extends FeatureTestCase
{
    public function test_me_returns_authenticated_user_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->getJson('/api/me');

        $response
            ->assertOk()
            ->assertExactJson([
                'id' => $user->id,
                'name' => $user->name,
                'email' => (string) $user->email,
            ]);
    }

    public function test_me_returns_unauthorized_for_guest(): void
    {
        $response = $this->getJson('/api/me');

        $response->assertUnauthorized();
    }
}
