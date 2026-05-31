<?php

namespace Tests\Feature\Flashcard;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use App\Modules\Flashcard\Infrastructure\Persistence\Models\Folder;
use PHPUnit\Framework\Attributes\Test;
use Tests\Feature\FeatureTestCase;

class ListParentFoldersEndpointTest extends FeatureTestCase
{
    #[Test]
    public function should_return_all_parent_folders_from_root_to_direct_parent(): void
    {
        $user = User::factory()->create();
        $rootFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Root folder',
        ]);
        $middleFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Middle folder',
            'parent_id' => $rootFolder->id,
        ]);
        $targetFolder = Folder::factory()->create([
            'user_id' => $user->id,
            'name' => 'Target folder',
            'parent_id' => $middleFolder->id,
        ]);
        Folder::factory()->create([
            'user_id' => $user->id,
            'parent_id' => $targetFolder->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/api/folders/$targetFolder->id/parents");

        $response->assertOk();
        $response->assertJsonFragments([
            [
                'id' => $rootFolder->id,
            ],
            [
                'id' => $middleFolder->id,
            ],
        ]);
    }

    #[Test]
    public function should_return_not_found_for_folder_owned_by_other_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $folder = Folder::factory()->create([
            'user_id' => $otherUser->id,
        ]);

        $this->actingAs($user);

        $response = $this->getJson("/api/folders/{$folder->id}/parents");

        $response->assertNotFound();
    }
}
