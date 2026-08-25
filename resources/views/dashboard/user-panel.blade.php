<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Your access and devices') }}
    </x-slot>

    <div class="ops-page" data-page="dashboard-user">
        {{-- Section 1: KPI stat row --}}
        <section class="ops-metrics page-load-stagger tabular-nums" aria-label="{{ __('Your statistics') }}" data-dashboard-summary>
            <x-ops-metric :label="__('Bound devices')" :value="$boundDevices" />
            <x-ops-metric :label="__('Usage')" :value="$usageTimeFormatted" />
            <x-ops-metric :label="__('Logins')" :value="$userStats['login_count'] ?? 0" />
            <x-ops-metric
                :label="__('License')"
                :value="$activeLicense ? $activeLicense->getStatusTextAttribute() : __('None')"
            />
        </section>

        {{-- Sections 2 and 3: current license detail + device summary --}}
        <div class="ops-split" data-dashboard-details>
            <article class="ops-panel" data-dashboard-card="license-status">
                <header class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('License') }}</h3>
                    <p class="ops-panel__meta">{{ __('Current access') }}</p>
                </header>

                @if ($activeLicense)
                    <div class="flex flex-wrap gap-2 mb-3">
                        <x-status-badge status="active" :text="$activeLicense->getStatusTextAttribute()" />
                        <x-status-badge status="upgrade" :text="$activeLicense->getPrivilegeTextAttribute()" />
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Key') }}</span>
                        <span class="ops-kv__value table-code text-xs">{{ $activeLicense->key }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Expires') }}</span>
                        <span class="ops-kv__value">{{ $activeLicense->expires_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Remaining') }}</span>
                        <span class="ops-kv__value">{{ $activeLicense->daysUntilExpiry() }} {{ __('days') }}</span>
                    </div>
                @else
                    <p class="ops-panel__meta mb-3">
                        {{ __('No active license. Activate a key to unlock premium features.') }}
                    </p>
                    <a href="{{ route('licenses.index') }}" class="btn btn-primary btn-sm gap-2 self-start">
                        <x-icon name="plus" class="h-4 w-4" />
                        {{ __('Licenses') }}
                    </a>
                @endif
            </article>

            <article class="ops-panel" data-dashboard-card="device-status">
                <header class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Devices') }}</h3>
                    <p class="ops-panel__meta">{{ __('Bound hardware') }}</p>
                </header>

                @if ($boundDevices > 0)
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Bound') }}</span>
                        <span class="ops-kv__value">{{ $boundDevices }}</span>
                    </div>
                    <a href="{{ route('devices.manage') }}" class="btn btn-secondary btn-sm gap-2 self-start mt-2">
                        <x-icon name="edit" class="h-4 w-4" />
                        {{ __('Manage') }}
                    </a>
                @else
                    <p class="ops-panel__meta mb-3">
                        {{ __('No devices bound yet.') }}
                    </p>
                    <a href="{{ route('devices.manage') }}" class="btn btn-primary btn-sm gap-2 self-start">
                        <x-icon name="plus" class="h-4 w-4" />
                        {{ __('Bind device') }}
                    </a>
                @endif
            </article>
        </div>
    </div>
</x-app-sidebar-layout>
