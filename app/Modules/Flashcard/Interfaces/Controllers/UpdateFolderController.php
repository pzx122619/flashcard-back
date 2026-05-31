<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Exceptions\FolderNameAlreadyUsedException;
use App\Modules\Flashcard\Application\Exceptions\InvalidFolderParentException;
use App\Modules\Flashcard\Application\UseCases\UpdateFolder\UpdateFolderService;
use App\Modules\Flashcard\Interfaces\Requests\UpdateFolderRequest;
use Illuminate\Http\JsonResponse;

final class UpdateFolderController extends Controller
{
    public function __construct(
        private UpdateFolderService $updateFolderService,
    ) {
    }

    public function __invoke(UpdateFolderRequest $request, string $folderId): JsonResponse
    {
        try {
            $folder = $this->updateFolderService->execute($folderId, $request->toDTO());
        } catch (FolderNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        } catch (FolderNameAlreadyUsedException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder name already used on this level'),
                status: JsonResponse::HTTP_UNPROCESSABLE_ENTITY,
            );
        } catch (InvalidFolderParentException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Invalid folder parent'),
                status: JsonResponse::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return new JsonResponse($folder->toArray());
    }
}
