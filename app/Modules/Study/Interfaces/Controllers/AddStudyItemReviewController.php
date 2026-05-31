<?php

namespace App\Modules\Study\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Study\Application\Exceptions\StudyItemNotFoundException;
use App\Modules\Study\Application\UseCases\AddStudyItemReview\AddStudyItemReviewService;
use App\Modules\Study\Interfaces\Requests\AddStudyItemReviewRequest;
use Illuminate\Http\JsonResponse;

final class AddStudyItemReviewController extends Controller
{
    public function __construct(
        private AddStudyItemReviewService $addStudyItemReviewService,
    ) {
    }

    public function __invoke(AddStudyItemReviewRequest $request): JsonResponse
    {
        try {
            $this->addStudyItemReviewService->execute($request->toDTO());
        } catch (StudyItemNotFoundException) {
            return new ErrorJsonResponse(
                message: __('study.Study item not found'),
                status: JsonResponse::HTTP_NOT_FOUND,
            );
        }

        return new JsonResponse(null, JsonResponse::HTTP_NO_CONTENT);
    }
}
