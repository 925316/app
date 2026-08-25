<?php

use App\Models\License;

it('flips expired licenses to the expired status on save', function () {
    $license = License::factory()->active()->create([
        'expires_at' => now()->addDay(),
    ]);

    $license->expires_at = now()->subDay();
    $license->save();

    expect($license->refresh()->status->value)->toBe(App\Enums\LicenseStatus::EXPIRED->value);
});

it('emits exactly one updated model event when lazily expiring', function () {
    $updatedCount = 0;

    License::updated(function () use (&$updatedCount): void {
        $updatedCount++;
    });

    $license = License::factory()->active()->create([
        'expires_at' => now()->addDay(),
    ]);

    $license->expires_at = now()->subHour();
    $license->save();

    // One event for the caller's save; the lazy-expiry write must not
    // re-enter the observer and fire a second Updated event.
    expect($updatedCount)->toBe(1);
});

it('does nothing extra when an already-expired license is saved again', function () {
    $updatedCount = 0;

    License::updated(function () use (&$updatedCount): void {
        $updatedCount++;
    });

    $license = License::factory()->active()->create([
        'expires_at' => now()->subDay(),
    ]);

    $license->notes = 'touch';
    $license->save();

    expect($license->refresh()->status->value)->toBe(App\Enums\LicenseStatus::EXPIRED->value)
        ->and($updatedCount)->toBe(1);
});
