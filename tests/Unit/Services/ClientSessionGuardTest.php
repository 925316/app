<?php

use App\Enums\LicenseStatus;
use App\Exceptions\ClientApiException;
use App\Models\Account;
use App\Models\AccountDevice;
use App\Models\ClientSession;
use App\Models\License;
use App\Services\ClientSessionGuard;

function guardValidPayload(): array
{
    return [
        'session_token' => 'guard-token-001',
        'license_key' => 'ABCDE-12ABC-ABCDE-ABCDE-ABCDE',
        'hwid' => 'HWID-GUARD-123',
        'nonce' => uniqid('nonce-'),
        'timestamp' => now()->timestamp,
    ];
}

function seedGuardSession(): array
{
    $account = Account::factory()->create();

    $device = AccountDevice::factory()->bound()->create([
        'account_id' => $account->id,
        'hwid_hash' => hash('sha256', 'HWID-GUARD-123'),
    ]);

    $session = ClientSession::factory()->create([
        'session_token' => 'guard-token-001',
        'account_id' => $account->id,
        'device_id' => $device->id,
    ]);

    return [$account, $device, $session];
}

it('authenticates a valid session and returns it with relations loaded', function () {
    [, , $session] = seedGuardSession();

    $authenticated = app(ClientSessionGuard::class)->authenticate(guardValidPayload(), 'license.check');

    expect($authenticated->id)->toBe($session->id)
        ->and($authenticated->relationLoaded('device'))->toBeTrue()
        ->and($authenticated->relationLoaded('account'))->toBeTrue();
});

it('rejects missing session tokens as auth required', function () {
    app(ClientSessionGuard::class)->authenticate(
        ['timestamp' => now()->timestamp, 'nonce' => 'n1', 'hwid' => 'x'],
        'license.check'
    );
})->throws(ClientApiException::class);

it('rejects stale timestamps outside the 300 second window', function () {
    seedGuardSession();

    $payload = guardValidPayload();
    $payload['timestamp'] = now()->subSeconds(301)->timestamp;

    try {
        app(ClientSessionGuard::class)->authenticate($payload, 'license.check');
        $this->fail('Expected timestampOutOfWindow exception.');
    } catch (ClientApiException $exception) {
        expect($exception->httpCode)->toBe(422)
            ->and($exception->errorCode->value)->toBe('TIMESTAMP_OUT_OF_WINDOW');
    }
});

it('rejects future timestamps beyond the window', function () {
    seedGuardSession();

    $payload = guardValidPayload();
    $payload['timestamp'] = now()->addSeconds(301)->timestamp;

    app(ClientSessionGuard::class)->authenticate($payload, 'license.check');
})->throws(ClientApiException::class);

it('rejects replayed nonces scoped to the action and session', function () {
    seedGuardSession();

    $guard = app(ClientSessionGuard::class);
    $payload = guardValidPayload();

    // First use acquires the nonce; second use is a replay.
    $guard->authenticate($payload, 'license.check');

    $payload['timestamp'] = now()->timestamp + 1;

    try {
        $guard->authenticate($payload, 'license.check');
        $this->fail('Expected nonce replay exception.');
    } catch (ClientApiException $exception) {
        expect($exception->httpCode)->toBe(409)
            ->and($exception->errorCode->value)->toBe('NONCE_REPLAY');
    }
});

it('rejects unknown session tokens as auth required', function () {
    seedGuardSession();

    $payload = guardValidPayload();
    $payload['session_token'] = 'unknown-token';

    app(ClientSessionGuard::class)->authenticate($payload, 'license.check');
})->throws(ClientApiException::class);

it('rejects hwid values that do not match the bound device fingerprint', function () {
    seedGuardSession();

    $payload = guardValidPayload();
    $payload['hwid'] = 'HWID-OTHER-999';

    try {
        app(ClientSessionGuard::class)->authenticate($payload, 'license.check');
        $this->fail('Expected device mismatch exception.');
    } catch (ClientApiException $exception) {
        expect($exception->httpCode)->toBe(422)
            ->and($exception->errorCode->value)->toBe('DEVICE_MISMATCH');
    }
});

it('resolves an owned effective license for the session account', function () {
    [$account] = seedGuardSession();

    $license = License::factory()->create([
        'key' => 'ABCDE-12ABC-ABCDE-ABCDE-ABCDE',
        'status' => LicenseStatus::ACTIVE->value,
        'used_by' => $account->id,
        'expires_at' => now()->addDays(30),
    ]);

    $session = ClientSession::where('session_token', 'guard-token-001')->first();

    $resolved = app(ClientSessionGuard::class)->resolveOwnedEffectiveLicense($session, $license->key);

    expect($resolved->id)->toBe($license->id);
});

it('rejects malformed license keys before lookup', function () {
    [, , $session] = seedGuardSession();

    try {
        app(ClientSessionGuard::class)->resolveOwnedEffectiveLicense($session, 'not-a-key');
        $this->fail('Expected license invalid exception.');
    } catch (ClientApiException $exception) {
        expect($exception->httpCode)->toBe(422)
            ->and($exception->errorCode->value)->toBe('LICENSE_INVALID');
    }
});

it('rejects effective licenses owned by another account without leaking details', function () {
    [$account] = seedGuardSession();
    $other = Account::factory()->create();

    License::factory()->create([
        'key' => 'ABCDE-12ABC-ABCDE-ABCDE-ABCDE',
        'status' => LicenseStatus::ACTIVE->value,
        'used_by' => $other->id,
        'expires_at' => now()->addDays(30),
    ]);

    $session = ClientSession::where('session_token', 'guard-token-001')->first();

    try {
        app(ClientSessionGuard::class)->resolveOwnedEffectiveLicense($session, 'ABCDE-12ABC-ABCDE-ABCDE-ABCDE');
        $this->fail('Expected auth required exception.');
    } catch (ClientApiException $exception) {
        // Ownership conflicts blur into AUTH_REQUIRED on purpose.
        expect($exception->httpCode)->toBe(401)
            ->and($exception->errorCode->value)->toBe('AUTH_REQUIRED')
            ->and($exception->getMessage())->not->toContain('other');
    }
});
