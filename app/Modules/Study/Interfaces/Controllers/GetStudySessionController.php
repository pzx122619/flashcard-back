<?php

namespace App\Modules\Study\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Study\Application\Exceptions\StudySessionFinishedException;
use App\Modules\Study\Application\Exceptions\StudySessionNotFoundException;
use App\Modules\Study\Application\UseCases\GetStudySession\GetStudySessionService;
use Illuminate\Http\JsonResponse;

final class GetStudySessionController extends Controller
{
    public function __construct(
        private GetStudySessionService $getStudySessionService,
    ) {
    }

    public function __invoke(string $studySessionId): JsonResponse
    {
        try {
            $studySession = $this->getStudySessionService->execute($studySessionId);
        } catch (StudySessionFinishedException) {
            return new ErrorJsonResponse(
                message: __('study.Study session is already finished'),
                status: JsonResponse::HTTP_CONFLICT,
            );
        } catch (StudySessionNotFoundException) {
            return new ErrorJsonResponse(
                message: __('study.Study session not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse($studySession->toArray());
    }
}
