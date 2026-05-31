<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Flashcard\Application\Exceptions\FlashcardNotFoundException;
use App\Modules\Flashcard\Application\UseCases\PatchFlashcard\PatchFlashcardService;
use App\Modules\Flashcard\Interfaces\Requests\PatchFlashcardRequest;
use Illuminate\Http\JsonResponse;

final class PatchFlashcardController extends Controller
{
    public function __construct(
        private PatchFlashcardService $patchFlashcardService,
    ) {
    }

    public function __invoke(PatchFlashcardRequest $request, string $flashcardId): JsonResponse
    {
        try {
            $flashcard = $this->patchFlashcardService->execute($flashcardId, $request->toDTO());
        } catch (FlashcardNotFoundException) {
            return new ErrorJsonResponse(
                message: __('flashcard.Flashcard not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse($flashcard->toArray());
    }
}
