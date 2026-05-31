<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class ListFoldersEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_return_paginated_folders_of_authenticated_user_when_parent_filter_is_not_provided(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $secondFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Zulu',
        ]);
        $firstFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Alpha',
        ]);
        $childFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $firstFolder->id,
            'name' => 'Bravo',
        ]);
        Folder::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            '/api/folders?pagination[page]=1&pagination[perPage]=10&sort[by]=name&sort[direction]=asc'
        );

        $response->assertOk();
        $response->assertJsonCount(3, 'items');
        $response->assertJsonPath('pagination.page', 1);
        $response->assertJsonPath('pagination.perPage', 10);
        $response->assertJsonPath('pagination.total', 3);
        $response->assertJsonPath('pagination.lastPage', 1);
        $this->assertSame(
            [$firstFolder->id, $childFolder->id, $secondFolder->id],
            array_column($response->json('items'), 'id'),
        );
    }

    #[Test]
    public function should_return_paginated_root_folders_when_parent_filter_is_explicitly_null(): void
    {
        $user = User::factory()->create();

        $secondFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Zulu',
        ]);
        $firstFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Alpha',
        ]);
        Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $firstFolder->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            '/api/folders?filters[parentId]=&pagination[page]=1&pagination[perPage]=10&sort[by]=name&sort[direction]=asc'
        );

        $response->assertOk();
        $response->assertJsonCount(2, 'items');
        $response->assertJsonPath('pagination.page', 1);
        $response->assertJsonPath('pagination.perPage', 10);
        $response->assertJsonPath('pagination.total', 2);
        $response->assertJsonPath('pagination.lastPage', 1);
        $this->assertSame(
            [$firstFolder->id, $secondFolder->id],
            array_column($response->json('items'), 'id'),
        );
    }

    #[Test]
    public function should_return_paginated_subfolders_for_parent_filter(): void
    {
        $user = User::factory()->create();
        $parentFolder = Folder::factory()->create([
            'user_id' => $user->id,
        ]);
        $firstChildFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $parentFolder->id,
            'name' => 'Alpha',
        ]);
        $secondChildFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $parentFolder->id,
            'name' => 'Bravo',
        ]);
        Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $firstChildFolder->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            "/api/folders?filters[parentId]={$parentFolder->id}&pagination[page]=2&pagination[perPage]=1&sort[by]=name&sort[direction]=asc"
        );

        $response->assertOk();
        $response->assertJsonCount(1, 'items');
        $response->assertJsonPath('pagination.page', 2);
        $response->assertJsonPath('pagination.perPage', 1);
        $response->assertJsonPath('pagination.total', 2);
        $response->assertJsonPath('pagination.lastPage', 2);
        $this->assertSame(
            [$secondChildFolder->id],
            array_column($response->json('items'), 'id'),
        );
    }

    #[Test]
    public function should_return_empty_list_for_parent_folder_belonging_to_other_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $parentFolder = Folder::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson(
            "/api/folders?filters[parentId]={$parentFolder->id}&pagination[page]=1&pagination[perPage]=10&sort[by]=name&sort[direction]=asc"
        );

        $response->assertOk();
        $response->assertJsonCount(0, 'items');
        $response->assertJsonPath('pagination.total', 0);
    }

    #[Test]
    public function should_return_validation_error_for_unsupported_sort_field(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->getJson(
            '/api/folders?pagination[page]=1&pagination[perPage]=10&sort[by]=parentId&sort[direction]=asc'
        );

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors(['sort.by']);
    }
}
