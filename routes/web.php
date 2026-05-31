<?php

use App\Modules\Auth\Interfaces\Controllers\LoginController;
use App\Modules\Auth\Interfaces\Controllers\LogoutController;
use App\Modules\Auth\Interfaces\Controllers\RegisterController;
use App\Modules\Auth\Interfaces\Controllers\RequestResetPasswordController;
use App\Modules\Auth\Interfaces\Controllers\ResetPasswordController;
use App\Modules\Auth\Interfaces\Controllers\VerifyEmailController;
use App\Modules\Auth\Interfaces\Controllers\VerifyResetPasswordController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
});

Route::prefix('auth')
    ->group(function (): void {
        Route::post('/register', RegisterController::class);
        Route::post('/reset-password/request', RequestResetPasswordController::class);
        Route::get('/reset-password/verify', VerifyResetPasswordController::class);
        Route::post('/reset-password', ResetPasswordController::class);
        Route::post('/login', LoginController::class);
        Route::get('/email/verify/{id}/{hash}', VerifyEmailController::class)
            ->name('auth.verification.verify');
        Route::group(['middleware' => 'auth'], function () {
            Route::post('/logout', LogoutController::class);
        });
    });
