<x-app-sidebar-layout>
    <x-slot name="header">
        {{ $log->event_type }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Event record and payload') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('logs.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to Logs') }}</a>
    </x-slot>

    @php
        $eventBadge = match ($log->event_level) {
            0 => 'info',
            1 => 'warning',
            default => 'danger',
        };

        $eventLevelLabel = match ($log->event_level) {
            0 => __('Info'),
            1 => __('Warning'),
            default => __('Error'),
        };

        $logDetailsJson = $log->details ? json_encode($log->details, JSON_PRETTY_PRINT) : null;
        $logRawJson = json_encode($log->toArray(), JSON_PRETTY_PRINT);
    @endphp

    <div class="ops-page" data-page="logs-show">
        <section class="ops-signals" aria-label="{{ __('Event state') }}">
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Event level') }}</span>
                <span class="ops-signal__value">
                    <x-status-badge :status="$eventBadge" :text="$eventLevelLabel" />
                </span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Event ID') }}</span>
                <span class="ops-signal__value">#{{ $log->id }}</span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Logged at') }}</span>
                <span class="ops-signal__value">{{ $log->created_at->format('Y-m-d H:i:s') }}
                    <span class="ops-panel__meta">{{ $log->created_at->diffForHumans() }}</span>
                </span>
            </div>
        </section>

        <div class="ops-split">
            <section class="ops-panel" aria-label="{{ __('Event basics') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Event basics') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Event type') }}</span>
                        <span class="ops-kv__value">{{ $log->event_type }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('IP address') }}</span>
                        <span class="ops-kv__value table-code">{{ $log->ip_address }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Logged at') }}</span>
                        <span class="ops-kv__value">{{ $log->created_at->format('Y-m-d H:i:s') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Last updated') }}</span>
                        <span class="ops-kv__value">{{ $log->updated_at->format('Y-m-d H:i:s') }}</span>
                    </div>
                </div>
            </section>

            <section class="ops-panel" aria-label="{{ __('Related entities') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Related entities') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Account') }}</span>
                        <span class="ops-kv__value">
                            @if ($log->account)
                                <span class="table-truncate" title="{{ $log->account->username }}">{{ $log->account->username }}</span>
                            @else
                                {{ __('System') }}
                            @endif
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Actor') }}</span>
                        <span class="ops-kv__value">
                            @if ($log->actor)
                                <span class="table-truncate" title="{{ $log->actor->username }}">{{ $log->actor->username }}</span>
                            @else
                                {{ __('System') }}
                            @endif
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('License') }}</span>
                        <span class="ops-kv__value">
                            @if ($log->license)
                                <a href="{{ route('licenses.show', $log->license) }}" class="table-code hover:underline" title="{{ $log->license->key }}">
                                    {{ $log->license->key }}
                                </a>
                            @else
                                {{ __('N/A') }}
                            @endif
                        </span>
                    </div>
                </div>
            </section>
        </div>

        @if ($logDetailsJson)
            <section class="ops-panel" aria-label="{{ __('Event details') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Event details') }}</h3>
                    <p class="ops-panel__meta">{{ __('Structured event payload') }}</p>
                </div>
                <pre class="table-code overflow-x-auto whitespace-pre-wrap break-all text-xs">{{ $logDetailsJson }}</pre>
            </section>
        @endif

        <section class="ops-panel" aria-label="{{ __('Raw data') }}">
            <div class="ops-panel__head">
                <h3 class="ops-panel__title">{{ __('Raw data') }}</h3>
                <p class="ops-panel__meta">{{ __('Full event record') }}</p>
            </div>
            <pre class="table-code overflow-x-auto whitespace-pre-wrap break-all text-xs">{{ $logRawJson }}</pre>
        </section>
    </div>
</x-app-sidebar-layout>
