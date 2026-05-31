<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Flashcard\Application\UseCases\ListFlashcardSets\ListFlashcardSetsService;
use App\Modules\Flashcard\Interfaces\Requests\ListFlashcardSetsRequest;
use Illuminate\Http\JsonResponse;

final class ListFlashcardSetsController extends Controller
{
    public function __construct(
        private ListFlashcardSetsService $listFlashcardSetsService,
    ) {
    }

    public function __invoke(ListFlashcardSetsRequest $request): JsonResponse
    {
        return new JsonResponse(
            $this->listFlashcardSetsService->execute($request->toDTO())
        );
    }
}
