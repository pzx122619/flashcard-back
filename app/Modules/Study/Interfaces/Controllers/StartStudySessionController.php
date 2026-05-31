<?php

namespace App\Modules\Study\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\CreatedJsonResponse;
use App\Modules\Study\Application\UseCases\StartStudySession\StartStudySessionService;
use App\Modules\Study\Interfaces\Requests\StartStudySessionRequest;
use Illuminate\Http\JsonResponse;

final class StartStudySessionController extends Controller
{
    public function __construct(
        private StartStudySessionService $startStudySessionService,
    ) {
    }

    public function __invoke(StartStudySessionRequest $request): JsonResponse
    {
        $studySession = $this->startStudySessionService->execute($request->toDTO());

        return new CreatedJsonResponse($studySession->id);
    }
}
