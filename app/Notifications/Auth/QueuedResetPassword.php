<?php

namespace App\Notifications\Auth;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

/**
 * Queued variant of the framework password reset email so SMTP latency
 * never blocks the reset request.
 */
class QueuedResetPassword extends ResetPassword implements ShouldQueue
{
    use InteractsWithQueue, Queueable;
}
