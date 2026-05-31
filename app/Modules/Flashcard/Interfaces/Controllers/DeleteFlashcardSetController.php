<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\UseCases\DeleteFlashcardSet\DeleteFlashcardSetService;
use Illuminate\Http\JsonResponse;

final class DeleteFlashcardSetController extends Controller
{
    public function __construct(
        private DeleteFlashcardSetService $deleteFlashcardSetService,
    ) {
    }

    public function __invoke(string $flashcardSetId): JsonResponse
    {
        try {
            $this->deleteFlashcardSetService->execute($flashcardSetId);
        } catch (FlashcardSetNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Flashcard set not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse(
            status: JsonResponse::HTTP_NO_CONTENT,
        );
    }
}
