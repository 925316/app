<?php

namespace App\Notifications\Auth;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

/**
 * Queued variant of the framework verification email so SMTP latency
 * never blocks the registration request.
 */
class QueuedVerifyEmail extends VerifyEmail implements ShouldQueue
{
    use InteractsWithQueue, Queueable;
}
