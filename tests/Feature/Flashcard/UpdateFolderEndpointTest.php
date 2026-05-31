<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class UpdateFolderEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_update_folder_name_and_parent(): void
    {
        $user = User::factory()->create();
        $newParentFolder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $updatedName = 'Updated Folder Name';

        $response = $this->putJson("/api/folders/{$folder->id}", [
            'name' => $updatedName,
            'parentId' => $newParentFolder->id,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('id', $folder->id);

        $this->assertDatabaseHas('folders', [
            'id' => $folder->id,
            'name' => $updatedName,
            'parent_id' => $newParentFolder->id,
        ]);
    }

    #[Test]
    public function should_return_validation_error_when_name_is_already_used_on_same_level(): void
    {
        $user = User::factory()->create();
        $parentFolder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $parentFolder->id,
        ]);
        $siblingFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $parentFolder->id,
        ]);

        $this->actingAs($user);

        $response = $this->putJson("/api/folders/{$folder->id}", [
            'name' => $siblingFolder->name,
            'parentId' => $parentFolder->id,
        ]);

        $response->assertUnprocessable();
    }

    #[Test]
    public function should_return_error_when_assigning_descendant_as_parent(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $childFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $folder->id,
        ]);

        $this->actingAs($user);

        $response = $this->putJson("/api/folders/{$folder->id}", [
            'name' => $folder->name,
            'parentId' => $childFolder->id,
        ]);

        $response->assertUnprocessable();
    }
}
