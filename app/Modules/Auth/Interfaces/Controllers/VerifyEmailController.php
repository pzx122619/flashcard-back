<?php

namespace App\Modules\Auth\Interfaces\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Auth\Application\Exceptions\InvalidEmailVerificationLinkException;
use App\Modules\Auth\Application\UseCases\VerifyEmail\VerifyEmailService;
use App\Modules\Auth\Interfaces\Requests\VerifyEmailRequest;
use Illuminate\Http\RedirectResponse;

final class VerifyEmailController extends Controller
{
    public function __construct(
        private VerifyEmailService $verifyEmailService,
    ) {
    }

    public function __invoke(VerifyEmailRequest $request): RedirectResponse
    {
        if (!$request->hasValidSignature()) {
            return $this->redirectToFrontend(false);
        }

        try {
            $this->verifyEmailService->execute($request->toDTO());
        } catch (InvalidEmailVerificationLinkException) {
            return $this->redirectToFrontend(false);
        }

        return $this->redirectToFrontend(true);
    }

    private function redirectToFrontend(bool $emailVerified): RedirectResponse
    {
        return redirect()->away(config('app.frontend_url') . '/?emailVerified=' . (int) $emailVerified);
    }
}
