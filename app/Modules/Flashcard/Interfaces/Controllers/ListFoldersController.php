<?php

namespace App\Modules\Flashcard\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Flashcard\Application\UseCases\ListFolders\ListFoldersService;
use App\Modules\Flashcard\Interfaces\Requests\ListFoldersRequest;
use Illuminate\Http\JsonResponse;

final class ListFoldersController extends Controller
{
    public function __construct(
        private ListFoldersService $listFoldersService,
    ) {
    }

    public function __invoke(ListFoldersRequest $request): JsonResponse
    {
        return new JsonResponse(
            $this->listFoldersService->execute($request->toDTO())
        );
    }
}
