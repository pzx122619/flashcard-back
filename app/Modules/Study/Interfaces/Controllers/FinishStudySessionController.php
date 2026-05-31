<?php

namespace App\Modules\Study\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Study\Application\Exceptions\StudySessionFinishedException;
use App\Modules\Study\Application\Exceptions\StudySessionNotFoundException;
use App\Modules\Study\Application\UseCases\FinishStudySession\FinishStudySessionService;
use Illuminate\Http\JsonResponse;

final class FinishStudySessionController extends Controller
{
    public function __construct(
        private FinishStudySessionService $finishStudySessionService,
    ) {
    }

    public function __invoke(string $studySessionId): JsonResponse
    {
        try {
            $this->finishStudySessionService->execute($studySessionId);
        } catch (StudySessionFinishedException) {
            return new ErrorJsonResponse(
                message: __('study.Study session has already been finished'),
                status: JsonResponse::HTTP_CONFLICT,
            );
        } catch (StudySessionNotFoundException) {
            return new ErrorJsonResponse(
                message: __('study.Study session not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse(null, JsonResponse::HTTP_NO_CONTENT);
    }
}
