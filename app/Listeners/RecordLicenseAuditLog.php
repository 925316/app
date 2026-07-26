<?php

namespace App\Listeners;

use App\Enums\EventType;
use App\Events\LicenseActivated;
use App\Events\LicenseCreated;
use App\Events\LicenseReactivated;
use App\Events\LicenseRevoked;
use App\Events\LicenseSuspended;
use App\Events\LicenseUpgraded;
use App\Events\PackageUploaded;
use App\Models\EventLog;
use Illuminate\Events\Dispatcher;

/**
 * Writes audit rows for domain events.
 *
 * This is the only consumer of the App\Events\License* / PackageUploaded
 * events; StatisticsService counts these EventLog rows (e.g. per-license
 * activation counts), so keep event_type values in sync with EventType.
 */
class RecordLicenseAuditLog
{
    public function subscribe(Dispatcher $events): array
    {
        return [
            LicenseCreated::class => 'handleLicenseCreated',
            LicenseActivated::class => 'handleLicenseActivated',
            LicenseSuspended::class => 'handleLicenseSuspended',
            LicenseReactivated::class => 'handleLicenseReactivated',
            LicenseRevoked::class => 'handleLicenseRevoked',
            LicenseUpgraded::class => 'handleLicenseUpgraded',
            PackageUploaded::class => 'handlePackageUploaded',
        ];
    }

    public function handleLicenseCreated(LicenseCreated $event): void
    {
        $this->log(EventType::LICENSE_CREATED, $event->license->id, $event->license->used_by);
    }

    public function handleLicenseActivated(LicenseActivated $event): void
    {
        $this->log(EventType::LICENSE_ACTIVATED, $event->license->id, $event->account->id);
    }

    public function handleLicenseSuspended(LicenseSuspended $event): void
    {
        $this->log(EventType::LICENSE_SUSPENDED, $event->license->id, $event->license->used_by, EventLog::LEVEL_WARN);
    }

    public function handleLicenseReactivated(LicenseReactivated $event): void
    {
        $this->log(EventType::LICENSE_REACTIVATED, $event->license->id, $event->license->used_by);
    }

    public function handleLicenseRevoked(LicenseRevoked $event): void
    {
        $this->log(EventType::LICENSE_REVOKED, $event->license->id, $event->license->used_by, EventLog::LEVEL_WARN);
    }

    public function handleLicenseUpgraded(LicenseUpgraded $event): void
    {
        $this->log(EventType::LICENSE_UPGRADED, $event->license->id, $event->license->used_by);
    }

    public function handlePackageUploaded(PackageUploaded $event): void
    {
        EventLog::create([
            'event_type' => EventType::SYSTEM_PACKAGE_UPLOADED->value,
            'event_level' => EventLog::LEVEL_INFO,
            'actor_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'details' => [
                'release_id' => $event->release->id,
                'version' => $event->release->version,
                'channel' => $event->release->release_channel,
            ],
        ]);
    }

    private function log(EventType $type, int $licenseId, ?int $accountId, int $level = EventLog::LEVEL_INFO): void
    {
        EventLog::create([
            'event_type' => $type->value,
            'event_level' => $level,
            'account_id' => $accountId,
            'license_id' => $licenseId,
            'actor_id' => auth()->id(),
            'ip_address' => request()->ip(),
        ]);
    }
}
