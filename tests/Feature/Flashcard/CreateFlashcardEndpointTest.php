<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class CreateFlashcardEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_create_flashcard_in_owned_flashcard_set(): void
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

        $response = $this->postJson("/api/flashcard-sets/{$flashcardSet->id}/flashcards", [
            'front' => 'cat',
            'back' => 'kot',
            'frontLanguageCode' => 'en',
            'backLanguageCode' => 'pl',
        ]);

        $flashcard = Flashcard::query()->firstOrFail();

        $response
            ->assertCreated()
            ->assertJsonFragment([
                'id' => $flashcard->id,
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

        $response = $this->postJson("/api/flashcard-sets/{$flashcardSet->id}/flashcards", [
            'front' => 'cat',
            'back' => 'kot',
            'frontLanguageCode' => 'en',
            'backLanguageCode' => 'pl',
        ]);

        $response->assertNotFound();
    }

    #[Test]
    public function should_create_flashcard_without_front_and_back(): void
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

        $response = $this->postJson("/api/flashcard-sets/{$flashcardSet->id}/flashcards", [
            'back' => null,
            'front' => null,
            'frontLanguageCode' => 'en',
            'backLanguageCode' => 'pl',
        ]);

        $response->assertCreated();
        $response->assertJsonFragment([
            'front' => '',
            'back' => '',
        ]);
    }
}
