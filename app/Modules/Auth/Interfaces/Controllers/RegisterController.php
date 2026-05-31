<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Auth\Application\Exceptions\EmailAlreadyExistsException;
use App\Modules\Auth\Application\UseCases\RegisterUser\RegisterUserService;
use App\Modules\Auth\Interfaces\Requests\RegisterRequest;
use Illuminate\Http\JsonResponse;

final class RegisterController extends Controller
{
    public function __construct(
        private RegisterUserService $registerUserService,
    ) {
    }

    public function __invoke(RegisterRequest $request): JsonResponse
    {
        try {
            $this->registerUserService->execute($request->toDTO());
        } catch (EmailAlreadyExistsException) {
            return new ErrorJsonResponse(
                message: __('auth.Email already exists'),
                status: JsonResponse::HTTP_CONFLICT
            );
        }

        return new JsonResponse(
            data: ['message' => __('auth.Verification email sent')],
            status: JsonResponse::HTTP_CREATED,
        );
    }
}
