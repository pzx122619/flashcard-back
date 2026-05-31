<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class GetFolderEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_return_owned_folder(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/api/folders/{$folder->id}");

        $response
            ->assertOk()
            ->assertJsonPath('id', $folder->id);
    }

    #[Test]
    public function should_return_not_found_for_folder_owned_by_other_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/api/folders/{$folder->id}");

        $response->assertNotFound();
    }
}
