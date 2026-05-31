<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class DeleteFolderEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_delete_folder_with_nested_subfolders(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $childFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $folder->id,
        ]);
        $grandchildFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $childFolder->id,
        ]);

        $this->actingAs($user);

        $response = $this->deleteJson("/api/folders/{$folder->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('folders', ['id' => $folder->id]);
        $this->assertDatabaseMissing('folders', ['id' => $childFolder->id]);
        $this->assertDatabaseMissing('folders', ['id' => $grandchildFolder->id]);
    }

    #[Test]
    public function should_return_not_found_when_deleting_folder_owned_by_other_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->deleteJson("/api/folders/{$folder->id}");

        $response->assertNotFound();
    }

    #[Test]
    public function should_return_unprocessable_when_folder_contains_flashcard_sets(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
        ]);

        $this->actingAs($user);

        $response = $this->deleteJson("/api/folders/{$folder->id}");

        $response->assertUnprocessable();
        $this->assertDatabaseHas('folders', ['id' => $folder->id]);
    }

    #[Test]
    public function should_return_unprocessable_when_descendant_folder_contains_flashcard_sets(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $childFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $folder->id,
        ]);
        FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $childFolder->id,
        ]);

        $this->actingAs($user);

        $response = $this->deleteJson("/api/folders/{$folder->id}");

        $response->assertUnprocessable();
        $this->assertDatabaseHas('folders', ['id' => $folder->id]);
        $this->assertDatabaseHas('folders', ['id' => $childFolder->id]);
    }
}
