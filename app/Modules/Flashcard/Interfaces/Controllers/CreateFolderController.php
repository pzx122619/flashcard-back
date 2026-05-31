<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\Exceptions\FolderNameAlreadyUsedException;
use App\Modules\Flashcard\Application\Exceptions\InvalidFolderParentException;
use App\Modules\Flashcard\Application\UseCases\CreateFolder\CreateFolderService;
use App\Modules\Flashcard\Interfaces\Requests\CreateFolderRequest;
use Illuminate\Http\JsonResponse;

final class CreateFolderController extends Controller
{
    public function __construct(
        private CreateFolderService $createFolderService,
    ) {
    }

    public function __invoke(CreateFolderRequest $request): JsonResponse
    {
        try {
            $folder = $this->createFolderService->execute($request->toDTO());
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

        return new JsonResponse(
            data: $folder->toArray(),
            status: JsonResponse::HTTP_CREATED,
        );
    }
}
