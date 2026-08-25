<?php

use Illuminate\Console\Scheduling\Schedule;

it('schedules the daily cleanup command', function () {
    $events = app(Schedule::class)->events();

    $cleanupEvents = array_filter($events, fn ($event) => str_contains($event->command ?? '', 'app:cleanup'));

    expect($cleanupEvents)->not->toBeEmpty();
});
