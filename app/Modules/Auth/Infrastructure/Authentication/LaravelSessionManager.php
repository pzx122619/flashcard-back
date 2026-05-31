<?php

namespace App\Modules\Auth\Infrastructure\Authentication;

use App\Modules\Auth\Infrastructure\Persistence\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

final class LaravelSessionManager
{
    public function authenticate(
        Request $request,
        User $user
    ): void {
        Auth::login($user);
        $request->session()->regenerate();
    }

    public function revokeSession(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
