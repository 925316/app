<?php

namespace App\Providers;

use App\Listeners\RecordLicenseAuditLog;
use App\Models\Account;
use App\Translation\EnglishKeyTranslator;
use Illuminate\Contracts\Translation\Translator as TranslatorContract;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->extend('translator', function (TranslatorContract $translator, $app) {
            return new EnglishKeyTranslator(
                $app['translation.loader'],
                $translator->getLocale()
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register observers
        \App\Models\License::observe(\App\Observers\LicenseObserver::class);

        // Authorization gates — the single vocabulary for privilege checks.
        // Controllers/views should use these instead of hasPrivilege(N).
        Gate::define('admin', fn (Account $account) => $account->isAdmin());
        Gate::define('licensed', fn (Account $account) => $account->isLicensed());
        Gate::define('tester-access', fn (Account $account) => $account->hasTesterAccess());

        // Domain event audit trail
        Event::subscribe(RecordLicenseAuditLog::class);
    }
}
