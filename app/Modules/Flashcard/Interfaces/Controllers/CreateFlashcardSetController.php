<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\UseCases\CreateFlashcardSet\CreateFlashcardSetService;
use App\Modules\Flashcard\Interfaces\Requests\CreateFlashcardSetRequest;
use Illuminate\Http\JsonResponse;

final class CreateFlashcardSetController extends Controller
{
    public function __construct(
        private CreateFlashcardSetService $createFlashcardSetService,
    ) {
    }

    public function __invoke(CreateFlashcardSetRequest $request): JsonResponse
    {
        try {
            $flashcardSet = $this->createFlashcardSetService->execute($request->toDTO());
        } catch (FolderNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse(
            data: $flashcardSet->toArray(),
            status: JsonResponse::HTTP_CREATED,
        );
    }
}
