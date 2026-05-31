<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\Exceptions\FolderNotFoundException;
use App\Modules\Flashcard\Application\UseCases\PatchFlashcardSet\PatchFlashcardSetService;
use App\Modules\Flashcard\Interfaces\Requests\PatchFlashcardSetRequest;
use Illuminate\Http\JsonResponse;

final class PatchFlashcardSetController extends Controller
{
    public function __construct(
        private PatchFlashcardSetService $patchFlashcardSetService,
    ) {
    }

    public function __invoke(PatchFlashcardSetRequest $request, string $flashcardSetId): JsonResponse
    {
        try {
            $flashcardSet = $this->patchFlashcardSetService->execute($flashcardSetId, $request->toDTO());
        } catch (FlashcardSetNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Flashcard set not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        } catch (FolderNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Folder not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse($flashcardSet->toArray());
    }
}
