<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Auth\Application\Exceptions\InvalidPasswordResetTokenException;
use App\Modules\Auth\Application\Exceptions\PasswordResetExpiredException;
use App\Modules\Auth\Application\UseCases\ResetPassword\ResetPasswordService;
use App\Modules\Auth\Interfaces\Requests\ResetPasswordRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\RateLimiter;

final class ResetPasswordController extends Controller
{
    public function __construct(
        private ResetPasswordService $resetPasswordService,
    ) {
    }

    public function __invoke(ResetPasswordRequest $request): JsonResponse
    {
        $requestDTO = $request->toDTO();

        try {
            $response = RateLimiter::attempt(
                'reset-password:'.$requestDTO->token,
                maxAttempts: 5,
                callback: fn () => $this->resetPasswordService->execute($requestDTO),
                decaySeconds: 1800
            );
        } catch (PasswordResetExpiredException) {
            return new ErrorJsonResponse(
                message: __('auth.Password reset token has expired'),
                status: JsonResponse::HTTP_CONFLICT
            );
        } catch (InvalidPasswordResetTokenException) {
            return new ErrorJsonResponse(
                message: __('auth.Invalid password reset token'),
                status: JsonResponse::HTTP_BAD_REQUEST
            );
        }

        if ($response === false) {
            return new ErrorJsonResponse(
                message: __('auth.Too many attempts, please try again later'),
                status: JsonResponse::HTTP_TOO_MANY_REQUESTS
            );
        }

        return new JsonResponse();
    }
}
