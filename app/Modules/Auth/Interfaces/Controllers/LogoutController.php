<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Infrastructure\Authentication\LaravelSessionManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LogoutController extends Controller
{
    public function __construct(
        private LaravelSessionManager $laravelSessionManager
    ) {
    }

    public function __invoke(
        Request $request,
    ): JsonResponse {
        $this->laravelSessionManager->revokeSession($request);

        return new JsonResponse(
            status: JsonResponse::HTTP_NO_CONTENT,
        );
    }
}
