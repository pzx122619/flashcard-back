<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FolderHasFlashcardSetsException;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\UseCases\DeleteFolder\DeleteFolderService;
use Illuminate\Http\JsonResponse;

final class DeleteFolderController extends Controller
{
    public function __construct(
        private DeleteFolderService $deleteFolderService,
    ) {
    }

    public function __invoke(string $folderId): JsonResponse
    {
        try {
            $this->deleteFolderService->execute($folderId);
        } catch (FolderNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        } catch (FolderHasFlashcardSetsException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder has flashcard sets'),
                status: JsonResponse::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new JsonResponse(
            status: JsonResponse::HTTP_NO_CONTENT,
        );
    }
}
