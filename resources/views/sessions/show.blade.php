<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Session') }} #{{ $session->id }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Heartbeat session record') }}
    </x-slot>

    @php
        $terminateSessionConfirmation = __('Are you sure you want to terminate this session? The client will be disconnected on next heartbeat check. This action cannot be undone.');
        $sessionToken = (string) $session->session_token;
        $sessionTokenPreview = \Illuminate\Support\Str::limit($sessionToken, 28, '...');
        $sessionClientVersion = (string) ($session->client_version ?? __('Unknown'));
        $sessionClientVersionPreview = \Illuminate\Support\Str::limit($sessionClientVersion, 22, '...');
        $deviceHash = (string) ($session->device->hwid_hash ?? '');
        $deviceHashPreview = $deviceHash !== ''
            ? \Illuminate\Support\Str::limit($deviceHash, 28, '...')
            : null;
        $deviceDisplayName = (string) ($session->device->device_name ?? $session->device->hwid_hash ?? __('Unknown Device'));
    @endphp

    <x-slot name="actions">
        <a href="{{ route('sessions.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to Sessions') }}</a>
        <form action="{{ route('sessions.destroy', $session) }}" method="POST" onsubmit="return confirm('{{ $terminateSessionConfirmation }}')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">{{ __('Terminate Session') }}</button>
        </form>
    </x-slot>

    <div class="ops-page" data-page="sessions-show">
        <section class="ops-metrics page-load-stagger" aria-label="{{ __('Session statistics') }}">
            <x-ops-metric :label="__('Status')" :value="$session->isActive() ? __('Active') : __('Expired')" />
            <x-ops-metric :label="__('Last Heartbeat')" :value="$session->last_heartbeat_at ? $session->last_heartbeat_at->diffForHumans() : __('Never')" />
            <x-ops-metric :label="__('Session Age')" :value="$session->age_in_minutes !== null ? number_format($session->age_in_minutes, 2).' '.__('min') : __('Unknown')" />
            <x-ops-metric :label="__('Client')" :value="\Illuminate\Support\Str::limit($sessionClientVersion, 18, '...')" />
        </section>

        <div class="ops-split">
            <section class="ops-panel" aria-label="{{ __('Session basics') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Session basics') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Status') }}</span>
                        <span class="ops-kv__value">
                            <x-status-badge :status="$session->isActive() ? 'active' : 'error'" :text="$session->isActive() ? __('Active') : __('Expired')" />
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Session token') }}</span>
                        <span class="ops-kv__value min-w-0">
                            <button
                                type="button"
                                class="badge badge-default table-inline-copy max-w-full justify-start"
                                title="{{ $sessionToken }}"
                                aria-label="{{ __('Copy full session token') }}"
                                data-copy-value="{{ $sessionToken }}"
                                onclick="copySessionField(this)">
                                <span class="table-truncate font-mono tabular-nums text-xs">{{ $sessionTokenPreview }}</span>
                            </button>
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('IP address') }}</span>
                        <span class="ops-kv__value table-code">{{ $session->ip_address ?? __('N/A') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Client version') }}</span>
                        <span class="ops-kv__value min-w-0">
                            <button
                                type="button"
                                class="badge badge-default table-inline-copy max-w-full justify-start"
                                title="{{ $sessionClientVersion }}"
                                aria-label="{{ __('Copy full client version') }}"
                                data-copy-value="{{ $sessionClientVersion }}"
                                onclick="copySessionField(this)">
                                <span class="table-truncate font-mono tabular-nums text-xs">{{ $sessionClientVersionPreview }}</span>
                            </button>
                        </span>
                    </div>
                </div>
            </section>

            <section class="ops-panel" aria-label="{{ __('Heartbeat timeline') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Heartbeat timeline') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Created at') }}</span>
                        <span class="ops-kv__value">{{ $session->created_at ? $session->created_at->format('Y-m-d H:i:s') : __('Unknown') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Last updated') }}</span>
                        <span class="ops-kv__value">{{ $session->updated_at ? $session->updated_at->format('Y-m-d H:i:s') : __('Unknown') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Last heartbeat') }}</span>
                        <span class="ops-kv__value">{{ $session->last_heartbeat_at ? $session->last_heartbeat_at->format('Y-m-d H:i:s') : __('Never') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Since last heartbeat') }}</span>
                        <span class="ops-kv__value">{{ $session->time_since_last_heartbeat !== null ? number_format($session->time_since_last_heartbeat, 2).' '.__('minutes') : __('Never') }}</span>
                    </div>
                </div>
            </section>
        </div>

        <div class="ops-split">
            <section class="ops-panel" aria-label="{{ __('Related account') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Related account') }}</h3>
                </div>

                @if ($session->account)
                    <div class="flex items-center gap-4">
                        <div class="table-avatar">
                            {{ $session->account->initials() }}
                        </div>

                        <div class="table-stack min-w-0 flex-1">
                            <div class="table-title table-truncate text-base" title="{{ $session->account->username }}">{{ $session->account->username }}</div>
                            <div class="table-meta break-all">{{ $session->account->email }}</div>
                        </div>

                        <a href="{{ route('accounts.show', $session->account) }}" class="btn btn-secondary btn-sm shrink-0">
                            {{ __('View Account') }}
                        </a>
                    </div>
                @else
                    <p class="ops-panel__meta">{{ __('No account is associated with this session. This can happen when the related account has been removed.') }}</p>
                @endif
            </section>

            <section class="ops-panel" aria-label="{{ __('Related device') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Related device') }}</h3>
                </div>

                @if ($session->device)
                    <div>
                        <div class="ops-kv">
                            <span class="ops-kv__label">{{ __('Device') }}</span>
                            <span class="ops-kv__value break-words" title="{{ $deviceDisplayName }}">{{ $deviceDisplayName }}</span>
                        </div>
                        <div class="ops-kv">
                            <span class="ops-kv__label">{{ __('Device ID:') }}</span>
                            <span class="ops-kv__value">{{ $session->device->id }}</span>
                        </div>
                        @if ($deviceHashPreview)
                            <div class="ops-kv">
                                <span class="ops-kv__label">{{ __('Hardware hash') }}</span>
                                <span class="ops-kv__value min-w-0">
                                    <button
                                        type="button"
                                        class="badge badge-default table-inline-copy max-w-full justify-start"
                                        title="{{ $deviceHash }}"
                                        aria-label="{{ __('Copy full device hash') }}"
                                        data-copy-value="{{ $deviceHash }}"
                                        onclick="copySessionField(this)">
                                        <span class="table-truncate font-mono tabular-nums text-xs">{{ $deviceHashPreview }}</span>
                                    </button>
                                </span>
                            </div>
                        @endif
                        @if ($session->device->bound_at)
                            <div class="ops-kv">
                                <span class="ops-kv__label">{{ __('Bound since:') }}</span>
                                <span class="ops-kv__value">{{ $session->device->bound_at->format('Y-m-d H:i:s') }}</span>
                            </div>
                        @endif
                    </div>
                @else
                    <p class="ops-panel__meta">{{ __('No device is associated with this session. This may indicate a deleted device or an unbound session.') }}</p>
                @endif
            </section>
        </div>
    </div>
</x-app-sidebar-layout>
