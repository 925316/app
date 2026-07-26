<?php

namespace App\Services;

use App\Exceptions\ClientApiException;
use App\Models\ClientSession;
use App\Models\License;

/**
 * The shared authentication pipeline for session-bound client API calls.
 *
 * Every authenticated client endpoint runs the same five checks:
 * timestamp window -> nonce replay -> session lookup -> device fingerprint,
 * and (for license endpoints) license ownership. Previously each controller
 * method hand-rolled these; this guard is now the single implementation.
 */
class ClientSessionGuard
{
    public const TIMESTAMP_WINDOW_SECONDS = 300;

    public function __construct(
        private readonly NonceGuardService $nonceGuardService,
    ) {}

    /**
     * Run the shared pipeline and return the authenticated session.
     *
     * @param  array<string, mixed>  $validated  the validated request payload
     * @param  string  $nonceAction  scope prefix for nonce isolation (e.g. 'license.activate')
     *
     * @throws ClientApiException
     */
    public function authenticate(array $validated, string $nonceAction): ClientSession
    {
        $sessionToken = $validated['session_token'] ?? null;
        if (! is_string($sessionToken) || $sessionToken === '') {
            throw ClientApiException::authRequired();
        }

        $this->assertTimestampWithinWindow((int) $validated['timestamp']);
        $this->assertNonceUnused($nonceAction.'|'.$sessionToken, (string) $validated['nonce']);

        $session = ClientSession::query()
            ->with(['device', 'account'])
            ->where('session_token', $sessionToken)
            ->first();

        if (! $session) {
            throw ClientApiException::authRequired();
        }

        $this->assertDeviceMatches($session, (string) $validated['hwid']);

        return $session;
    }

    /**
     * Resolve a license by key and assert it is effective and owned by the
     * session's account. Shared by check/unbind (activate has its own rules
     * in LicenseService).
     *
     * @throws ClientApiException
     */
    public function resolveOwnedEffectiveLicense(ClientSession $session, string $licenseKey): License
    {
        if (! LicenseService::validateLicenseKeyFormat($licenseKey)) {
            throw ClientApiException::licenseInvalid();
        }

        $license = License::query()->where('key', $licenseKey)->first();
        if (! $license) {
            throw ClientApiException::licenseInvalid();
        }

        if (
            ! $license->isActive()
            || $license->expires_at === null
            || $license->used_by === null
        ) {
            throw ClientApiException::licenseIneffective();
        }

        if ($license->used_by !== $session->account_id) {
            throw ClientApiException::authRequired();
        }

        return $license;
    }

    /**
     * @throws ClientApiException
     */
    public function assertTimestampWithinWindow(int $timestamp): void
    {
        if (abs(now()->timestamp - $timestamp) > self::TIMESTAMP_WINDOW_SECONDS) {
            throw ClientApiException::timestampOutOfWindow();
        }
    }

    /**
     * @throws ClientApiException
     */
    public function assertNonceUnused(string $scope, string $nonce): void
    {
        if (! $this->nonceGuardService->acquire($scope, $nonce)) {
            throw ClientApiException::nonceReplay();
        }
    }

    /**
     * @throws ClientApiException
     */
    private function assertDeviceMatches(ClientSession $session, string $hwid): void
    {
        $boundDevice = $session->device;
        $incomingHwidHash = hash('sha256', $hwid);

        if (! $boundDevice || ! is_string($boundDevice->hwid_hash) || ! hash_equals($boundDevice->hwid_hash, $incomingHwidHash)) {
            throw ClientApiException::deviceMismatch();
        }
    }
}
