<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class CreateFlashcardSetEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_create_flashcard_set_in_owned_folder(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->postJson('/api/flashcard-sets', [
            'name' => 'German Basics',
            'folderId' => $folder->id,
            'frontLanguageCode' => 'de',
            'backLanguageCode' => 'pl',
        ]);

        $flashcardSet = FlashcardSet::query()->firstOrFail();

        $response
            ->assertCreated()
            ->assertJsonPath('id', $flashcardSet->id)
            ->assertJsonPath('folderId', $folder->id);

        $this->assertDatabaseHas('flashcard_sets', [
            'id' => $flashcardSet->id,
            'user_id' => $user->id,
            'folder_id' => $folder->id,
        ]);
    }

    #[Test]
    public function should_return_not_found_when_folder_does_not_belong_to_authenticated_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->postJson('/api/flashcard-sets', [
            'name' => 'German Basics',
            'folderId' => $folder->id,
            'frontLanguageCode' => 'de',
            'backLanguageCode' => 'pl',
        ]);

        $response->assertNotFound();
    }

    #[Test]
    public function should_create_flashcard_set_without_folder(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->postJson('/api/flashcard-sets', [
            'name' => 'German Basics',
            'frontLanguageCode' => 'de',
            'backLanguageCode' => 'pl',
        ]);

        $flashcardSet = FlashcardSet::query()->firstOrFail();

        $response
            ->assertCreated()
            ->assertJsonPath('id', $flashcardSet->id)
            ->assertJsonPath('folderId', null);

        $this->assertDatabaseHas('flashcard_sets', [
            'id' => $flashcardSet->id,
            'user_id' => $user->id,
            'folder_id' => null,
        ]);
    }
}
