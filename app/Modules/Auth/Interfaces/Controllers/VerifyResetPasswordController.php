<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Auth\Application\Exceptions\InvalidPasswordResetTokenException;
use App\Modules\Auth\Application\Exceptions\PasswordResetExpiredException;
use App\Modules\Auth\Application\UseCases\VerifyResetPasswordToken\VerifyResetPasswordTokenService;
use App\Modules\Auth\Interfaces\Requests\VerifyResetPasswordTokenRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\RateLimiter;

final class VerifyResetPasswordController extends Controller
{
    public function __construct(
        private VerifyResetPasswordTokenService $verifyResetPasswordTokenService,
    ) {
    }

    public function __invoke(VerifyResetPasswordTokenRequest $request): JsonResponse
    {
        $requestDTO = $request->toDTO();

        try {
            $response = RateLimiter::attempt(
                'verify-reset-password:'.$requestDTO->token,
                maxAttempts: 5,
                callback: fn () => $this->verifyResetPasswordTokenService->execute($requestDTO),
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

        return new JsonResponse(
            $response->toArray()
        );
    }
}
