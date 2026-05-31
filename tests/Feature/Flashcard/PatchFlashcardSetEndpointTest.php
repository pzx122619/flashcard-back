<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class PatchFlashcardSetEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_update_flashcard_set_name_folder_and_languages(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $newFolder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $flashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
        ]);

        $this->actingAs($user);

        $response = $this->patchJson("/api/flashcard-sets/{$flashcardSet->id}", [
            'name' => 'Updated set name',
            'folderId' => $newFolder->id,
            'frontLanguageCode' => 'es',
            'backLanguageCode' => 'en',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('id', $flashcardSet->id)
            ->assertJsonPath('name', 'Updated set name')
            ->assertJsonPath('folderId', $newFolder->id)
            ->assertJsonPath('frontLanguageCode', 'es')
            ->assertJsonPath('backLanguageCode', 'en');

        $this->assertDatabaseHas('flashcard_sets', [
            'id' => $flashcardSet->id,
            'name' => 'Updated set name',
            'folder_id' => $newFolder->id,
            'front_language_code' => 'es',
            'back_language_code' => 'en',
        ]);
    }

    #[Test]
    public function should_return_not_found_when_flashcard_set_does_not_belong_to_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $flashcardSet = FlashcardSet::factory()->create([
            'user_id' => $otherUser->id,
            'folder_id' => Folder::factory()->create([
                'user_id' => $otherUser->id,
            ])->id,
        ]);

        $this->actingAs($user);

        $response = $this->patchJson("/api/flashcard-sets/{$flashcardSet->id}", [
            'name' => 'Updated set name',
        ]);

        $response->assertNotFound();
    }

    #[Test]
    public function should_allow_removing_flashcard_set_from_folder(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $flashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
        ]);

        $this->actingAs($user);

        $response = $this->patchJson("/api/flashcard-sets/{$flashcardSet->id}", [
            'folderId' => null,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('id', $flashcardSet->id)
            ->assertJsonPath('folderId', null);

        $this->assertDatabaseHas('flashcard_sets', [
            'id' => $flashcardSet->id,
            'folder_id' => null,
        ]);
    }
}
