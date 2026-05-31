<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Kernel\Responses\ErrorJsonResponse;
use App\Modules\Auth\Application\Exceptions\EmailNotVerifiedException;
use App\Modules\Auth\Application\Exceptions\InvalidCredentialsException;
use App\Modules\Auth\Application\UseCases\AuthenticateUser\AuthenticateUserService;
use App\Modules\Auth\Infrastructure\Authentication\LaravelSessionManager;
use App\Modules\Auth\Interfaces\Requests\LoginRequest;
use Illuminate\Http\JsonResponse;

final class LoginController extends Controller
{
    public function __construct(
        private AuthenticateUserService $authenticateUserService,
        private LaravelSessionManager $laravelSessionManager,
    ) {
    }

    public function __invoke(
        LoginRequest $request
    ): JsonResponse {
        try {
            $user = $this->authenticateUserService->execute($request->toDTO());
        } catch (InvalidCredentialsException) {
            return new ErrorJsonResponse(
                message: __('auth.User not found')
            );
        } catch (EmailNotVerifiedException) {
            return new ErrorJsonResponse(
                message: __('auth.Email is not verified'),
                status: JsonResponse::HTTP_FORBIDDEN,
            );
        }

        $this->laravelSessionManager->authenticate(
            request: $request,
            user: $user
        );

        return new JsonResponse(
            status: JsonResponse::HTTP_NO_CONTENT
        );
    }
}
