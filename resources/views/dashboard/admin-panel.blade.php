<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('System overview') }}
    </x-slot>

    @php
        // Conventional three-section dashboard. Every figure derives from data
        // already loaded by DashboardController (StatisticsService) - no
        // additional queries happen in this view.
        $totalAccounts = $stats['total_accounts'] ?? 0;
        $unverifiedAccounts = $stats['unverified_accounts'] ?? 0;
        $suspendedAccounts = $stats['suspended_accounts'] ?? 0;
        $totalLicenses = $stats['total_licenses'] ?? 0;
        $activeLicenses = $stats['active_licenses'] ?? 0;
        $expiredLicenses = $stats['expired_licenses'] ?? 0;

        // Trivial derivations of the loaded stats only.
        $otherLicenses = max($totalLicenses - $activeLicenses - $expiredLicenses, 0);
        $activeRatio = $totalLicenses > 0 ? (int) round(($activeLicenses / $totalLicenses) * 100) : 0;

        $accountIssues = [];
        if ($unverifiedAccounts > 0) {
            $accountIssues[] = __(':count unverified', ['count' => $unverifiedAccounts]);
        }
        if ($suspendedAccounts > 0) {
            $accountIssues[] = __(':count suspended', ['count' => $suspendedAccounts]);
        }

        $cacheConnected = $databaseStatus['cache']['connected'] ?? false;
        $connectionUsage = min($databaseStatus['connections']['usage_percent'] ?? 0, 100);
        $pendingJobs = $databaseStatus['queues']['pending_jobs'] ?? 0;
        $failedJobs = $databaseStatus['queues']['failed_jobs'] ?? 0;
        $dbError = $databaseStatus['error'] ?? null;
    @endphp

    <div class="ops-page" data-page="dashboard-admin">
        @if ($dbError)
            <div class="ops-panel" data-dashboard-error>
                <p class="ops-panel__meta">{{ __('Attention') }}</p>
                <p class="ops-panel__title">{{ $dbError }}</p>
            </div>
        @endif

        {{-- Section 1: KPI stat row --}}
        <section class="ops-metrics page-load-stagger tabular-nums" aria-label="{{ __('Dashboard statistics') }}" data-dashboard-stat-grid>
            <x-ops-metric
                :label="__('Total licenses')"
                :value="$totalLicenses"
                :hint="__(':ratio% currently active', ['ratio' => $activeRatio])"
            />
            <x-ops-metric
                :label="__('Active licenses')"
                :value="$activeLicenses"
                :hint="$expiredLicenses > 0 || $otherLicenses > 0
                    ? __(':expired expired - :other other states', ['expired' => $expiredLicenses, 'other' => $otherLicenses])
                    : __('No expired licenses')"
            />
            <x-ops-metric
                :label="__('Expired licenses')"
                :value="$expiredLicenses"
                :hint="$expiredLicenses > 0 ? __('Requires attention') : __('No action required')"
            />
            <x-ops-metric
                :label="__('Accounts')"
                :value="$totalAccounts"
                :hint="count($accountIssues) > 0 ? implode(' - ', $accountIssues) : __('No flags')"
            />
        </section>

        {{-- Section 2: system health breakdown (stat breakdown from loaded data) --}}
        <section class="ops-split" data-dashboard-panels>
            <article class="ops-panel" data-dashboard-card="database-info" data-dashboard-database>
                <header class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Database') }}</h3>
                    <p class="ops-panel__meta">{{ __('Connection details') }}</p>
                </header>

                <div>
                    <div class="ops-kv"><span class="ops-kv__label">{{ __('Name') }}</span><span class="ops-kv__value">{{ $databaseStatus['database']['name'] ?? __('Unknown') }}</span></div>
                    <div class="ops-kv"><span class="ops-kv__label">{{ __('Version') }}</span><span class="ops-kv__value">{{ $databaseStatus['database']['version'] ?? __('Unknown') }}</span></div>
                    <div class="ops-kv"><span class="ops-kv__label">{{ __('Driver') }}</span><span class="ops-kv__value">{{ $databaseStatus['database']['driver'] ?? __('Unknown') }}</span></div>
                    <div class="ops-kv"><span class="ops-kv__label">{{ __('Size') }}</span><span class="ops-kv__value">{{ number_format($databaseStatus['database']['size_mb'] ?? 0, 2) }} {{ __('MB') }}</span></div>
                    <div class="ops-kv"><span class="ops-kv__label">{{ __('Connected') }}</span><span class="ops-kv__value">{{ $databaseStatus['connections']['threads_connected'] ?? 0 }} / {{ $databaseStatus['connections']['max_connections'] ?? 0 }}</span></div>
                    <div class="ops-kv"><span class="ops-kv__label">{{ __('Running') }}</span><span class="ops-kv__value">{{ $databaseStatus['connections']['threads_running'] ?? 0 }}</span></div>
                </div>

                <div class="dash-progress">
                    {{-- Linear pool-usage meter: amber only under real pressure >= 90% --}}
                    <div class="dashboard-metric-label flex items-center justify-between text-xs">
                        <span>{{ __('Connection utilization') }}</span>
                        <span class="font-mono tabular-nums">{{ $connectionUsage }}%</span>
                    </div>
                    <div class="dash-progress__track">
                        <div class="dash-progress__fill" style="width: {{ $connectionUsage }}%;{{ $connectionUsage >= 90 ? ' background-color: rgb(var(--color-warning));' : '' }}"></div>
                    </div>
                </div>
            </article>

            <article class="ops-panel" data-dashboard-card="runtime-status">
                <header class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Runtime') }}</h3>
                    <p class="ops-panel__meta">{{ __('Queues and cache') }}</p>
                </header>

                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Pending jobs') }}</span>
                        <span class="ops-kv__value flex items-center gap-2">
                            {{ $pendingJobs }}
                            @if ($pendingJobs > 0)
                                <x-status-badge status="warning" :text="__('Pending')" />
                            @endif
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Failed jobs') }}</span>
                        <span class="ops-kv__value flex items-center gap-2">
                            {{ $failedJobs }}
                            @if ($failedJobs > 0)
                                <x-status-badge status="danger" :text="__('Failing')" />
                            @endif
                        </span>
                    </div>
                    <div class="ops-kv"><span class="ops-kv__label">{{ __('DB uptime') }}</span><span class="ops-kv__value">{{ $databaseStatus['uptime']['formatted'] ?? __('Unknown') }}</span></div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Cache') }} ({{ $databaseStatus['cache']['type'] ?? __('Unknown') }})</span>
                        <span class="ops-kv__value">
                            <x-status-badge :status="$cacheConnected ? 'active' : 'inactive'" :text="$cacheConnected ? __('Connected') : __('Disconnected')" />
                        </span>
                    </div>
                </div>
            </article>
        </section>

        {{-- Section 3: recent activity table --}}
        <article class="ops-panel" data-dashboard-card="recent-activity">
            <header class="ops-panel__head">
                <h3 class="ops-panel__title">{{ __('Recent activity') }}</h3>
                <p class="ops-panel__meta">{{ __('Last 7 days') }}</p>
            </header>

            <table class="data-table">
                <thead>
                    <tr>
                        <th class="table-header-cell">{{ __('Event') }}</th>
                        <th class="table-header-cell table-header-cell-fit text-right">{{ __('Count') }}</th>
                    </tr>
                </thead>
                <tbody class="table-body">
                    <tr class="table-row">
                        <td class="table-cell-primary">{{ __('New accounts registered') }}</td>
                        <td class="table-cell-fit text-right table-code">{{ number_format($recentActivity['new_accounts'] ?? 0) }}</td>
                    </tr>
                    <tr class="table-row">
                        <td class="table-cell-primary">{{ __('Login events recorded') }}</td>
                        <td class="table-cell-fit text-right table-code">{{ number_format($recentActivity['login_events'] ?? 0) }}</td>
                    </tr>
                    <tr class="table-row">
                        <td class="table-cell-primary">{{ __('Accounts with session activity') }}</td>
                        <td class="table-cell-fit text-right table-code">{{ number_format($recentActivity['active_sessions'] ?? 0) }}</td>
                    </tr>
                </tbody>
            </table>
        </article>
    </div>
</x-app-sidebar-layout>
