<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\UseCases\ListParentFolders\ListParentFoldersService;
use Illuminate\Http\JsonResponse;

final class ListParentFoldersController extends Controller
{
    public function __construct(
        private ListParentFoldersService $listParentFoldersService,
    ) {
    }

    public function __invoke(string $folderId): JsonResponse
    {
        try {
            $parentFolders = $this->listParentFoldersService->execute($folderId);
        } catch (FolderNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse($parentFolders);
    }
}
