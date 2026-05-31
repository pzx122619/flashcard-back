<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\FlashcardSet;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class ListFlashcardSetsEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_return_paginated_flashcard_sets_filtered_by_folder_and_sorted_by_name(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $otherFolder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        $secondFlashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
            'name' => 'Zeta',
        ]);
        $firstFlashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
            'name' => 'Alpha',
        ]);
        FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $otherFolder->id,
        ]);
        FlashcardSet::factory()->create([
            'user_id' => $otherUser->id,
            'folder_id' => Folder::factory()->create([
                'user_id' => $otherUser->id,
            ])->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            "/api/flashcard-sets?filters[folderId]={$folder->id}&pagination[page]=1&pagination[perPage]=10&sort[by]=name&sort[direction]=asc"
        );

        $response->assertOk();
        $response->assertJsonCount(2, 'items');
        $response->assertJsonPath('pagination.page', 1);
        $response->assertJsonPath('pagination.perPage', 10);
        $response->assertJsonPath('pagination.total', 2);
        $response->assertJsonPath('pagination.lastPage', 1);
        $this->assertSame(
            [$firstFlashcardSet->id, $secondFlashcardSet->id],
            array_column($response->json('items'), 'id'),
        );
    }

    #[Test]
    public function should_return_empty_list_for_folder_belonging_to_other_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            "/api/flashcard-sets?filters[folderId]={$folder->id}&pagination[page]=1&pagination[perPage]=10&sort[by]=name&sort[direction]=asc"
        );

        $response->assertOk();
        $response->assertJsonCount(0, 'items');
        $response->assertJsonPath('pagination.total', 0);
    }

    #[Test]
    public function should_paginate_and_sort_flashcard_sets(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
            'name' => 'Alpha',
        ]);
        $secondFlashcardSet = FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
            'name' => 'Bravo',
        ]);
        FlashcardSet::factory()->create([
            'user_id' => $user->id,
            'folder_id' => $folder->id,
            'name' => 'Charlie',
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            "/api/flashcard-sets?filters[folderId]={$folder->id}&pagination[page]=2&pagination[perPage]=1&sort[by]=name&sort[direction]=desc"
        );

        $response->assertOk();
        $response->assertJsonCount(1, 'items');
        $response->assertJsonPath('pagination.page', 2);
        $response->assertJsonPath('pagination.perPage', 1);
        $response->assertJsonPath('pagination.total', 3);
        $response->assertJsonPath('pagination.lastPage', 3);
        $this->assertSame(
            [$secondFlashcardSet->id],
            array_column($response->json('items'), 'id'),
        );
    }

    #[Test]
    public function should_return_validation_error_for_unsupported_sort_field(): void
    {
        $user = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            "/api/flashcard-sets?filters[folderId]={$folder->id}&pagination[page]=1&pagination[perPage]=10&sort[by]=folderId&sort[direction]=asc"
        );

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['sort.by']);
    }
}
