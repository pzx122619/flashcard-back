<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Auth\Application\Exceptions\UserDoesNotExistException;
use App\Modules\Auth\Application\UseCases\RequestResetPassword\RequestResetPasswordService;
use App\Modules\Auth\Interfaces\Requests\RequestResetPasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\RateLimiter;

final class RequestResetPasswordController extends Controller
{
    public function __construct(
        private RequestResetPasswordService $requestResetPasswordService,
    ) {
    }

    public function __invoke(RequestResetPasswordRequest $request): JsonResponse
    {
        $requestDTO = $request->toDTO();

        try {
            $executed = RateLimiter::attempt(
                'reset-password:'.$requestDTO->email,
                maxAttempts: 1,
                callback: fn () => $this->requestResetPasswordService->execute($requestDTO),
                decaySeconds: 1800
            );
        } catch (UserDoesNotExistException) {
            return new ErrorJsonResponse(
                message: __('auth.User does not exist'),
                status: JsonResponse::HTTP_CONFLICT
            );
        }

        if ($executed === false) {
            return new ErrorJsonResponse(
                message: __('auth.Too many attempts, please try again later'),
                status: JsonResponse::HTTP_TOO_MANY_REQUESTS
            );
        }

        return new JsonResponse(
            status: JsonResponse::HTTP_CREATED,
        );
    }
}
