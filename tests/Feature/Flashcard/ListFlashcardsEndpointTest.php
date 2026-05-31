<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class ListFlashcardsEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_return_only_flashcards_from_owned_flashcard_set(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $otherFolder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $flashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
        ]);
        $otherFlashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $otherFolder->id,
        ]);

        $firstFlashcard = Flashcard::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSet->id,
        ]);
        $secondFlashcard = Flashcard::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSet->id,
        ]);
        Flashcard::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $otherFlashcardSet->id,
        ]);
        Flashcard::factory()->create([
            'user_id' => $otherUser->id,
            'flashcard_set_id' => FlashcardSet::factory()->create([
                'user_id' => $otherUser->id,
                'folder_id' => Folder::factory()->create([
                    'user_id' => $otherUser->id,
                ])->id,
            ])->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/api/flashcard-sets/{$flashcardSet->id}/flashcards");

        $response
            ->assertOk()
            ->assertJsonCount(2);

        $this->assertSame(
            [$firstFlashcard->id, $secondFlashcard->id],
            array_column($response->json(), 'id'),
        );
    }

    #[Test]
    public function should_return_not_found_for_flashcard_set_owned_by_other_user(): void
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

        $response = $this->getJson("/api/flashcard-sets/{$flashcardSet->id}/flashcards");

        $response->assertNotFound();
    }
}
