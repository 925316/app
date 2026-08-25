<?php

namespace App\Observers;

use App\Enums\LicenseStatus;
use App\Models\License;

class LicenseObserver
{
    /**
     * Handle the License "created" event.
     */
    public function created(License $license): void
    {
        //
    }

    /**
     * Handle the License "updated" event.
     */
    public function updated(License $license): void
    {
        // Lazy expiry: flip the status when time has passed. saveQuietly()
        // prevents the status write from re-entering this observer and
        // emitting a duplicate Updated model event.
        if ($license->status !== LicenseStatus::EXPIRED && $license->isExpired()) {
            $license->status = LicenseStatus::EXPIRED;
            $license->saveQuietly();
        }
    }

    /**
     * Handle the License "deleted" event.
     */
    public function deleted(License $license): void
    {
        //
    }

    /**
     * Handle the License "restored" event.
     */
    public function restored(License $license): void
    {
        //
    }

    /**
     * Handle the License "force deleted" event.
     */
    public function forceDeleted(License $license): void
    {
        //
    }
}
