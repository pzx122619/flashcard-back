<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Application\UseCases\GetCurrentUser\GetCurrentUserService;
use Illuminate\Http\JsonResponse;

final class CurrentUserController extends Controller
{
    public function __construct(
        private GetCurrentUserService $getCurrentUserService
    ) {
    }

    public function __invoke(): JsonResponse
    {
        return new JsonResponse(
            $this->getCurrentUserService->execute()
        );
    }
}
