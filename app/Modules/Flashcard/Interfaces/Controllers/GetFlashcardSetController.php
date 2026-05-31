<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\UseCases\GetFlashcardSet\GetFlashcardSetService;
use Illuminate\Http\JsonResponse;

final class GetFlashcardSetController extends Controller
{
    public function __construct(
        private GetFlashcardSetService $getFlashcardSetService,
    ) {
    }

    public function __invoke(string $flashcardSetId): JsonResponse
    {
        try {
            $flashcardSet = $this->getFlashcardSetService->execute($flashcardSetId);
        } catch (FlashcardSetNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Flashcard set not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse($flashcardSet->toArray());
    }
}
