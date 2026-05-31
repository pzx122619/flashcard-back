<?php

namespace App\Modules\Auth\Providers;

use App\Modules\Auth\Application\Ports\SendEmailVerificationLinkInterface;
use App\Modules\Auth\Application\Ports\SendPasswordResetLinkInterface;
use App\Modules\Auth\Infrastructure\Authentication\CurrentUserProvider;
use App\Modules\Auth\Infrastructure\Mail\SendEmailVerificationLink;
use App\Modules\Auth\Infrastructure\Mail\SendPasswordResetLink;
use App\Modules\Shared\Application\Ports\CurrentUserProviderInterface;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Infrastructure/Persistence/Migrations');

        $this->app->bind(
            CurrentUserProviderInterface::class,
            CurrentUserProvider::class
        );
        $this->app->bind(
            SendPasswordResetLinkInterface::class,
            SendPasswordResetLink::class
        );
        $this->app->bind(
            SendEmailVerificationLinkInterface::class,
            SendEmailVerificationLink::class
        );
    }
}
