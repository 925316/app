@php use App\Models\License; @endphp

<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('System overview') }}
    </x-slot>

    @php
        $totalLicenses = $stats['total_licenses'] ?? 0;
        $activeRatio = $totalLicenses > 0 ? round((($stats['active_licenses'] ?? 0) / $totalLicenses) * 100) : 0;
        $cacheConnected = $databaseStatus['cache']['connected'] ?? false;
        $connectionUsage = min($databaseStatus['connections']['usage_percent'] ?? 0, 100);
    @endphp

    <div class="ops-page" data-page="dashboard-admin">
        <section class="ops-metrics page-load-stagger tabular-nums" aria-label="{{ __('Dashboard statistics') }}" data-dashboard-stat-grid>
            <x-ops-metric :label="__('Accounts')" :value="$stats['total_accounts'] ?? 0" />
            <x-ops-metric :label="__('Active licenses')" :value="$stats['active_licenses'] ?? 0" />
            <x-ops-metric :label="__('Suspended')" :value="$stats['suspended_accounts'] ?? 0" />
            <x-ops-metric :label="__('Expired licenses')" :value="$stats['expired_licenses'] ?? 0" />
        </section>

        <section class="ops-signals">
            <article class="ops-signal">
                <span class="ops-signal__label">{{ __('Active license ratio') }}</span>
                <div class="ops-signal__value">
                    <span>{{ $activeRatio }}%</span>
                    <x-status-badge :status="$activeRatio >= 70 ? 'stable' : ($activeRatio >= 40 ? 'warning' : 'inactive')" :text="$activeRatio >= 70 ? __('Healthy') : ($activeRatio >= 40 ? __('Watch') : __('Critical'))" />
                </div>
            </article>
            <article class="ops-signal">
                <span class="ops-signal__label">{{ __('Unverified accounts') }}</span>
                <div class="ops-signal__value">{{ $stats['unverified_accounts'] ?? 0 }}</div>
            </article>
            <article class="ops-signal">
                <span class="ops-signal__label">{{ __('Last updated') }}</span>
                <div class="ops-signal__value text-[0.9375rem] font-medium">{{ now()->format('M d, Y H:i') }}</div>
            </article>
        </section>

        <section class="ops-split" data-dashboard-panels>
            <article class="ops-panel" data-dashboard-card="recent-activity">
                <header class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Recent activity') }}</h3>
                    <p class="ops-panel__meta">{{ __('Last 7 days') }}</p>
                </header>

                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('New accounts') }}</span>
                        <span class="ops-kv__value">{{ $recentActivity['new_accounts'] ?? 0 }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Active sessions') }}</span>
                        <span class="ops-kv__value">{{ $recentActivity['active_sessions'] ?? 0 }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Login events') }}</span>
                        <span class="ops-kv__value">{{ $recentActivity['login_events'] ?? 0 }}</span>
                    </div>
                </div>
            </article>

            <article class="ops-panel" data-dashboard-card="system-health">
                <header class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Operational posture') }}</h3>
                    <p class="ops-panel__meta">{{ __('System health') }}</p>
                </header>

                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Total users') }}</span>
                        <span class="ops-kv__value">{{ $stats['total_accounts'] ?? 0 }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Unverified') }}</span>
                        <span class="ops-kv__value">{{ $stats['unverified_accounts'] ?? 0 }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Active license ratio') }}</span>
                        <span class="ops-kv__value">
                            <x-status-badge :status="$activeRatio >= 70 ? 'stable' : ($activeRatio >= 40 ? 'warning' : 'inactive')" :text="$activeRatio.'%'" />
                        </span>
                    </div>
                </div>
            </article>
        </section>

        <section class="dash-infra" data-dashboard-database>
            <div class="ops-panel__head px-0.5">
                <h2 class="ops-panel__title">{{ __('Infrastructure') }}</h2>
                <p class="ops-panel__meta">{{ __('Database and runtime') }}</p>
            </div>

            @if (isset($databaseStatus['error']))
                <div class="ops-panel" data-dashboard-error>
                    <p class="ops-panel__meta">{{ __('Attention') }}</p>
                    <p class="ops-panel__title">{{ $databaseStatus['error'] }}</p>
                </div>
            @endif

            <div class="dash-infra-grid">
                <article class="ops-panel" data-dashboard-card="database-info">
                    <header class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Database') }}</h3>
                        <p class="ops-panel__meta">{{ __('Connection details') }}</p>
                    </header>
                    <div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Name') }}</span><span class="ops-kv__value">{{ $databaseStatus['database']['name'] ?? __('Unknown') }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Version') }}</span><span class="ops-kv__value">{{ $databaseStatus['database']['version'] ?? __('Unknown') }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Size') }}</span><span class="ops-kv__value">{{ number_format($databaseStatus['database']['size_mb'] ?? 0, 2) }} {{ __('MB') }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Driver') }}</span><span class="ops-kv__value">{{ $databaseStatus['database']['driver'] ?? __('Unknown') }}</span></div>
                    </div>
                </article>

                <article class="ops-panel" data-dashboard-card="connection-pool">
                    <header class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Connections') }}</h3>
                        <p class="ops-panel__meta">{{ __('Pool usage') }}</p>
                    </header>
                    <div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Max') }}</span><span class="ops-kv__value">{{ $databaseStatus['connections']['max_connections'] ?? 0 }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Connected') }}</span><span class="ops-kv__value">{{ $databaseStatus['connections']['threads_connected'] ?? 0 }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Running') }}</span><span class="ops-kv__value">{{ $databaseStatus['connections']['threads_running'] ?? 0 }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Usage') }}</span><span class="ops-kv__value"><x-status-badge :status="$connectionUsage > 80 ? 'warning' : 'info'" :text="$connectionUsage.'%'" /></span></div>
                    </div>
                    <div class="dash-progress">
                        <div class="dashboard-metric-label flex items-center justify-between text-xs">
                            <span>{{ __('Utilization') }}</span>
                            <span class="font-mono tabular-nums">{{ $connectionUsage }}%</span>
                        </div>
                        <div class="dash-progress__track">
                            {{-- Semantic fill: amber when pool pressure is high, brand green when healthy --}}
                            <div class="dash-progress__fill" style="width: {{ $connectionUsage }}%;{{ $connectionUsage >= 90 ? ' background-color: rgb(var(--color-warning));' : '' }}"></div>
                        </div>
                    </div>
                </article>

                <article class="ops-panel" data-dashboard-card="queue-jobs">
                    <header class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Queues') }}</h3>
                        <p class="ops-panel__meta">{{ __('Jobs') }}</p>
                    </header>
                    <div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Pending') }}</span><span class="ops-kv__value">{{ $databaseStatus['queues']['pending_jobs'] ?? 0 }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Failed') }}</span><span class="ops-kv__value">{{ $databaseStatus['queues']['failed_jobs'] ?? 0 }}</span></div>
                    </div>
                </article>

                <article class="ops-panel" data-dashboard-card="system-status">
                    <header class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Availability') }}</h3>
                        <p class="ops-panel__meta">{{ __('Runtime') }}</p>
                    </header>
                    <div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('DB uptime') }}</span><span class="ops-kv__value">{{ $databaseStatus['uptime']['formatted'] ?? __('Unknown') }}</span></div>
                        <div class="ops-kv"><span class="ops-kv__label">{{ __('Cache') }} ({{ $databaseStatus['cache']['type'] ?? __('Unknown') }})</span><span class="ops-kv__value"><x-status-badge :status="$cacheConnected ? 'active' : 'inactive'" :text="$cacheConnected ? __('Connected') : __('Disconnected')" /></span></div>
                        @if (isset($databaseStatus['cache']['db_size']))
                            <div class="ops-kv"><span class="ops-kv__label">{{ __('Cache keys') }}</span><span class="ops-kv__value">{{ $databaseStatus['cache']['db_size'] ?? 0 }}</span></div>
                        @endif
                    </div>
                </article>
            </div>
        </section>
    </div>
</x-app-sidebar-layout>
