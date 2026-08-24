<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('My Devices') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Current binding and device history') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('devices.manage') }}" class="btn btn-primary btn-sm gap-2">
            <x-icon name="desktop" class="h-4 w-4" />
            {{ __('Manage Device') }}
        </a>
    </x-slot>

    @php
        $unbindDeviceConfirmation = __('Unbind this device?');
        $historyTotal = $devices->total();
        $visibleHistoryCount = $devices->count();
        $currentDeviceShortHwid = $currentDevice?->hwid_hash
            ? \Illuminate\Support\Str::limit($currentDevice->hwid_hash, 18, '...')
            : null;
    @endphp

    <div class="ops-page" data-page="devices-index">
        <section class="ops-metrics page-load-stagger" aria-label="{{ __('Device statistics') }}">
            <x-ops-metric :label="__('Total History Entries')" :value="$historyTotal" />
            <x-ops-metric :label="__('Visible On This Page')" :value="$visibleHistoryCount" />
            <x-ops-metric :label="__('Current Binding')" :value="$currentDevice ? __('Bound') : __('None')" />
        </section>

        <section class="ops-panel" aria-label="{{ __('Current device') }}">
            @if ($currentDevice)
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Current device') }}</h3>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge status="active" :text="__('Currently Bound')" />
                            <button
                                type="button"
                                class="badge badge-default table-inline-copy max-w-full"
                                title="{{ $currentDevice->hwid_hash }}"
                                aria-label="{{ __('Copy full HWID') }}"
                                data-copy-value="{{ $currentDevice->hwid_hash }}"
                                data-device-hwid-copy="true"
                                onclick="copyDeviceValue(this)"
                            >
                                <span class="table-truncate table-truncate-lg font-mono text-sm tabular-nums">
                                    {{ $currentDeviceShortHwid }}
                                </span>
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('devices.unbind') }}" method="POST" onsubmit="return confirm('{{ $unbindDeviceConfirmation }}')">
                        @csrf
                        <x-danger-button class="btn-sm">
                            {{ __('Unbind Current Device') }}
                        </x-danger-button>
                    </form>
                </div>

                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Bound since') }}</span>
                        <span class="ops-kv__value">
                            {{ $currentDevice->bound_at ? $currentDevice->bound_at->format('Y-m-d H:i') : __('Unknown') }}
                            @if ($currentDevice->bound_at)
                                <span class="ops-panel__meta">{{ $currentDevice->bound_at->diffForHumans() }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('IP address') }}</span>
                        <span class="ops-kv__value table-code">{{ $currentDevice->ip_address ?? __('Unknown') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Region') }}</span>
                        <span class="ops-kv__value">{{ $currentDevice->country_code ?? __('Unknown') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Last seen') }}</span>
                        <span class="ops-kv__value">
                            {{ $currentDevice->last_seen_at ? $currentDevice->last_seen_at->format('Y-m-d H:i') : __('Unknown') }}
                            @if ($currentDevice->last_seen_at)
                                <span class="ops-panel__meta">{{ $currentDevice->last_seen_at->diffForHumans() }}</span>
                            @endif
                        </span>
                    </div>
                </div>
            @else
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('No active device binding') }}</h3>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge status="warning" :text="__('No Device Bound')" />
                    </div>
                </div>

                <p class="ops-panel__meta">
                    {{ __('You have not bound any device to your account yet. Use the management surface to bind a device without changing the current routes or ownership rules.') }}
                </p>
            @endif
        </section>

        <section class="ops-workspace" data-devices-panel aria-label="{{ __('My device history') }}">
            <x-table :headers="[__('Device'), __('Activity'), __('Status'), __('Actions')]" :emptyColspan="4" compact="true" ariaLabel="{{ __('Device history table') }}">
                @forelse ($devices as $device)
                    <tr class="table-row">
                        <td class="table-cell-primary">
                            @if ($device->hwid_hash)
                                <div class="table-stack table-stack-tight min-w-0">
                                    <button
                                        type="button"
                                        class="badge badge-default table-inline-copy max-w-full"
                                        title="{{ $device->hwid_hash }}"
                                        aria-label="{{ __('Copy full HWID') }}"
                                        data-copy-value="{{ $device->hwid_hash }}"
                                        data-device-hwid-copy="true"
                                        onclick="copyDeviceValue(this)"
                                    >
                                        <span class="table-truncate table-truncate-md font-mono text-xs sm:text-sm tabular-nums">
                                            {{ \Illuminate\Support\Str::limit($device->hwid_hash, 18, '...') }}
                                        </span>
                                    </button>
                                    <div class="table-meta">{{ __('Device ID:') }} {{ $device->id }}</div>
                                    <div class="table-meta table-code table-truncate table-truncate-sm" title="{{ $device->ip_address ?? __('Unknown') }}">
                                        {{ $device->ip_address ?? __('Unknown') }} · {{ $device->country_code ?? __('Unknown') }}
                                    </div>
                                </div>
                            @else
                                <span class="table-meta">{{ __('N/A') }}</span>
                            @endif
                        </td>

                        <td class="table-cell">
                            <div class="table-stack table-stack-tight table-code">
                                <div>{{ __('Last:') }} {{ $device->last_seen_at ? $device->last_seen_at->format('Y-m-d H:i') : __('Unknown') }}</div>
                                <div class="table-meta">{{ __('First:') }} {{ $device->first_seen_at ? $device->first_seen_at->format('Y-m-d H:i') : __('Unknown') }}</div>
                            </div>
                        </td>

                        <td class="table-cell table-cell-fit">
                            <div class="table-stack table-stack-tight">
                                @if ($device->bound_at && ! $device->unbound_at)
                                    <x-status-badge status="active" :text="__('Currently Bound')" />
                                    <span class="table-meta">{{ __('Current binding') }}</span>
                                @else
                                    <x-status-badge status="default" :text="__('Historical')" />
                                    <span class="table-meta">
                                        {{ $device->unbound_at ? __('Unbound') : __('History entry') }}
                                    </span>
                                @endif
                            </div>
                        </td>

                        <td class="table-cell table-cell-fit whitespace-nowrap text-right">
                            @if ($device->isBound())
                                <div class="table-actions table-actions--nowrap">
                                    <form method="POST" action="{{ route('devices.unbind') }}" class="inline" onsubmit="return confirm('{{ $unbindDeviceConfirmation }}');">
                                        @csrf

                                        <button type="submit" class="table-action table-action--danger">
                                            {{ __('Unbind') }}
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="table-meta">{{ __('No actions') }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr class="table-row">
                        <td colspan="4" class="table-empty">
                            <div class="table-empty-state">
                                <x-icon name="desktop" class="table-empty-icon" />
                                <p class="table-empty-title">{{ __('No device history found.') }}</p>
                                <p class="table-empty-copy">{{ __('Bind a device to start building a visible history on this surface.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-table>

            <div class="ops-foot">
                <x-pagination :paginator="$devices" />
            </div>
        </section>
    </div>
</x-app-sidebar-layout>
