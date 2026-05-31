<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\UseCases\ListFlashcards\ListFlashcardsService;
use Illuminate\Http\JsonResponse;

final class ListFlashcardsController extends Controller
{
    public function __construct(
        private ListFlashcardsService $listFlashcardsService,
    ) {
    }

    public function __invoke(string $flashcardSetId): JsonResponse
    {
        try {
            $flashcards = $this->listFlashcardsService->execute($flashcardSetId);
        } catch (FlashcardSetNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Flashcard set not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse($flashcards);
    }
}
