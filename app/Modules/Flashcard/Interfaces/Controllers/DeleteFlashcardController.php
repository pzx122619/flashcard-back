<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FlashcardNotFoundException;
use App\Modules\Flashcard\Application\UseCases\DeleteFlashcard\DeleteFlashcardService;
use Illuminate\Http\JsonResponse;

final class DeleteFlashcardController extends Controller
{
    public function __construct(
        private DeleteFlashcardService $deleteFlashcardService,
    ) {
    }

    public function __invoke(string $flashcardId): JsonResponse
    {
        try {
            $this->deleteFlashcardService->execute($flashcardId);
        } catch (FlashcardNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Flashcard not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse(
            status: JsonResponse::HTTP_NO_CONTENT,
        );
    }
}
