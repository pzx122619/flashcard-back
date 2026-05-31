<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Flashcard;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class PatchFlashcardEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_update_flashcard_content_and_keep_languages_when_not_provided(): void
    {
        $user = User::factory()->create();
        $flashcard = Flashcard::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->patchJson("/api/flashcards/{$flashcard->id}", [
            'front' => 'updated front',
            'back' => 'updated back',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('id', $flashcard->id)
            ->assertJsonPath('front', 'updated front')
            ->assertJsonPath('back', 'updated back')
            ->assertJsonPath('frontLanguageCode', $flashcard->front_language_code)
            ->assertJsonPath('backLanguageCode', $flashcard->back_language_code);

        $this->assertDatabaseHas('flashcards', [
            'id' => $flashcard->id,
            'front' => 'updated front',
            'back' => 'updated back',
            'front_language_code' => $flashcard->front_language_code,
            'back_language_code' => $flashcard->back_language_code,
        ]);
    }

    #[Test]
    public function should_update_flashcard_languages(): void
    {
        $user = User::factory()->create();
        $flashcard = Flashcard::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->patchJson("/api/flashcards/{$flashcard->id}", [
            'frontLanguageCode' => 'de',
            'backLanguageCode' => 'fr',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('id', $flashcard->id)
            ->assertJsonPath('frontLanguageCode', 'de')
            ->assertJsonPath('backLanguageCode', 'fr');

        $this->assertDatabaseHas('flashcards', [
            'id' => $flashcard->id,
            'front_language_code' => 'de',
            'back_language_code' => 'fr',
        ]);
    }
}
