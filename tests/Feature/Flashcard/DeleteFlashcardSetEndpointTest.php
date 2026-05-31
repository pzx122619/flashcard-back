<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class DeleteFlashcardSetEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_delete_flashcard_set_with_all_its_flashcards(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $flashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
        ]);
        $firstFlashcard = Flashcard::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSet->id,
        ]);
        $secondFlashcard = Flashcard::factory()->create([
            'user_id' => $user->id,
            'flashcard_set_id' => $flashcardSet->id,
        ]);

        $this->actingAs($user);

        $response = $this->deleteJson("/api/flashcard-sets/{$flashcardSet->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('flashcards', ['id' => $firstFlashcard->id]);
        $this->assertDatabaseMissing('flashcards', ['id' => $secondFlashcard->id]);
        $this->assertDatabaseMissing('flashcard_sets', ['id' => $flashcardSet->id]);
    }
}
