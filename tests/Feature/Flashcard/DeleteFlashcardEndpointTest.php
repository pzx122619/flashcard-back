<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class DeleteFlashcardEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_delete_owned_flashcard(): void
    {
        $user = User::factory()->create();
        $flashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => Folder::factory()->create([
                'user_id' => $user->id,
            ])->id,
        ]);
        $flashcard = Flashcard::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSet->id,
        ]);

        $this->actingAs($user);

        $response = $this->deleteJson("/api/flashcards/{$flashcard->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('flashcards', ['id' => $flashcard->id]);
        $this->assertDatabaseHas('flashcard_sets', ['id' => $flashcardSet->id]);
    }
}
