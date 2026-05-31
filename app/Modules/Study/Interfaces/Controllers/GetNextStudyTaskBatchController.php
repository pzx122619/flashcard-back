<?php

namespace App\Modules\Study\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Study\Application\Exceptions\StudySessionFinishedException;
use App\Modules\Study\Application\Exceptions\StudySessionNotFoundException;
use App\Modules\Study\Application\UseCases\GetNextStudyTaskBatch\GetNextStudyTaskBatchService;
use App\Modules\Study\Interfaces\Requests\GetNextStudyTaskBatchRequest;
use Illuminate\Http\JsonResponse;

final class GetNextStudyTaskBatchController extends Controller
{
    public function __construct(
        private GetNextStudyTaskBatchService $getNextStudyTaskBatchService,
    ) {
    }

    public function __invoke(
        GetNextStudyTaskBatchRequest $request,
    ): JsonResponse {
        try {
            $studyTaskBatchDTO = $this->getNextStudyTaskBatchService->execute($request->toDTO());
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

        return new JsonResponse($studyTaskBatchDTO->toArray());
    }
}
