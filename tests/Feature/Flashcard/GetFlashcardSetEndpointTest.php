<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class GetFlashcardSetEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_return_owned_flashcard_set(): void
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

        $response = $this->getJson("/api/flashcard-sets/{$flashcardSet->id}");

        $response
            ->assertOk()
            ->assertJsonPath('id', $flashcardSet->id);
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

        $response = $this->getJson("/api/flashcard-sets/{$flashcardSet->id}");

        $response->assertNotFound();
    }
}
