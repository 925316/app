<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Production maintenance: prune old event logs, stale client sessions,
// and retired signing key metadata. Requires schedule:run via cron.
Schedule::command('app:cleanup')->daily()->at('04:00');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
