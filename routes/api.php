<?php

use App\Http\Controllers\ClientLicenseController;
use App\Http\Controllers\ClientPackageController;
use Illuminate\Support\Facades\Route;

// Client API baseline: 60 requests/min per client IP. Endpoint-specific
// limits (login failure throttling) are enforced inside the controller.
Route::middleware('throttle:60,1')->group(function () {
    Route::prefix('account')->group(function () {
        Route::post('/login', [ClientLicenseController::class, 'login'])
            ->name('api.account.login');
    });

    Route::prefix('license')->group(function () {
        Route::post('/check', [ClientLicenseController::class, 'check'])
            ->name('api.license.check');

        Route::post('/activate', [ClientLicenseController::class, 'activate'])
            ->name('api.license.activate');

        Route::post('/unbind', [ClientLicenseController::class, 'unbind'])
            ->name('api.license.unbind');
    });

    Route::prefix('update')->group(function () {
        Route::get('/check', [ClientPackageController::class, 'check'])
            ->name('api.update.check');
    });
});
