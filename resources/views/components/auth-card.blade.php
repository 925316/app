@props(['showStatus' => false])

<section class="card-glass auth-card-shell p-6 sm:p-8" aria-labelledby="auth-panel-title" data-auth-card>
    <div class="auth-card-shell-body">
        @if ($showStatus)
            <x-auth-session-status :status="session('status')" />
        @endif

        {{ $slot }}
    </div>
</section>
