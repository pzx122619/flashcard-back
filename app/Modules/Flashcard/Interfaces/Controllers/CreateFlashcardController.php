<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FlashcardSetNotFoundException;
use App\Modules\Flashcard\Application\UseCases\CreateFlashcard\CreateFlashcardService;
use App\Modules\Flashcard\Interfaces\Requests\CreateFlashcardRequest;
use Illuminate\Http\JsonResponse;

final class CreateFlashcardController extends Controller
{
    public function __construct(
        private CreateFlashcardService $createFlashcardService,
    ) {
    }

    public function __invoke(CreateFlashcardRequest $request, string $flashcardSetId): JsonResponse
    {
        try {
            $flashcard = $this->createFlashcardService->execute($request->toDTO($flashcardSetId));
        } catch (FlashcardSetNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Flashcard set not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse(
            data: $flashcard->toArray(),
            status: JsonResponse::HTTP_CREATED,
        );
    }
}
