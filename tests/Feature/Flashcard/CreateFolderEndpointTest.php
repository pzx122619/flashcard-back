<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class CreateFolderEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_create_root_folder_when_parent_is_not_provided(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->postJson('/api/folders', [
            'name' => 'German',
        ]);

        $folder = Folder::query()->firstOrFail();

        $response
            ->assertCreated()
            ->assertJsonPath('id', $folder->id);

        $this->assertDatabaseHas('folders', [
            'id' => $folder->id,
            'user_id' => $user->id,
            'name' => 'German',
            'parent_id' => null,
        ]);
    }

    #[Test]
    public function should_return_validation_error_when_name_is_already_used_on_same_level(): void
    {
        $user = User::factory()->create();
        $existingFolder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->postJson('/api/folders', [
            'name' => $existingFolder->name,
        ]);

        $response->assertUnprocessable();
    }

    #[Test]
    public function should_return_not_found_when_parent_folder_does_not_exist(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->postJson('/api/folders', [
            'name' => 'German',
            'parentId' => (string) fake()->uuid(),
        ]);

        $response->assertNotFound();
    }

}
