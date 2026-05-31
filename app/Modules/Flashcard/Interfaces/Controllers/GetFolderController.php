<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\UseCases\GetFolder\GetFolderService;
use Illuminate\Http\JsonResponse;

final class GetFolderController extends Controller
{
    public function __construct(
        private GetFolderService $getFolderService,
    ) {
    }

    public function __invoke(string $folderId): JsonResponse
    {
        try {
            $folder = $this->getFolderService->execute($folderId);
        } catch (FolderNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse($folder->toArray());
    }
}
