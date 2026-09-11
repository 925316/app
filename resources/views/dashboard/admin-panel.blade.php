<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('System overview') }}
    </x-slot>

    @php
        // Attention-first dashboard. Every figure derives from data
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
        $activeShare = $totalLicenses > 0 ? round(($activeLicenses / $totalLicenses) * 100, 1) : 0;
        $expiredShare = $totalLicenses > 0 ? round(($expiredLicenses / $totalLicenses) * 100, 1) : 0;
        $otherShare = max(100 - $activeShare - $expiredShare, 0);

        $accountIssues = [];
        if ($unverifiedAccounts > 0) {
            $accountIssues[] = __(':count unverified', ['count' => $unverifiedAccounts]);
        }
        if ($suspendedAccounts > 0) {
            $accountIssues[] = __(':count suspended', ['count' => $suspendedAccounts]);
        }

        $cacheConnected = $databaseStatus['cache']['connected'] ?? false;
        $pendingJobs = $databaseStatus['queues']['pending_jobs'] ?? 0;
        $failedJobs = $databaseStatus['queues']['failed_jobs'] ?? 0;
        $dbError = $databaseStatus['error'] ?? null;

        $attentionCount = ($expiredLicenses > 0 ? 1 : 0)
            + ($suspendedAccounts > 0 ? 1 : 0)
            + ($unverifiedAccounts > 0 ? 1 : 0)
            + ($failedJobs > 0 ? 1 : 0)
            + ($pendingJobs > 0 ? 1 : 0)
            + ($cacheConnected ? 0 : 1);
    @endphp

    <div class="ops-page" data-page="dashboard-admin">
        @if ($dbError)
            <div class="ops-panel" data-dashboard-error>
                <p class="ops-panel__meta">{{ __('Attention') }}</p>
                <p class="ops-panel__title">{{ $dbError }}</p>
            </div>
        @endif

        {{-- Section 1: attention queue (what needs a human now) --}}
        <section class="dash-section" aria-label="{{ __('Attention queue') }}" data-dashboard-panels>
            <div class="dash-section__head">
                <div>
                    <p class="dash-section__eyebrow">{{ __('Attention queue') }}</p>
                    <h2 class="dash-section__title">{{ $attentionCount > 0 ? __(':count items need review', ['count' => $attentionCount]) : __('All clear') }}</h2>
                </div>
                <p class="dash-section__meta">{{ __('Last 7 days') }}</p>
            </div>

            <div class="dash-attention">
                @if ($expiredLicenses > 0)
                    <div class="dash-attention__row">
                        <span class="dash-attention__dot dash-attention__dot--danger" aria-hidden="true"></span>
                        <div class="dash-attention__copy">
                            <p class="dash-attention__title">{{ __('Expired licenses') }} · {{ $expiredLicenses }}</p>
                            <p class="dash-attention__desc">{{ __('Requires attention') }}</p>
                        </div>
                        <a href="{{ route('licenses.index', ['status' => 'expired']) }}" class="table-action table-action--primary dash-attention__action">{{ __('View') }}</a>
                    </div>
                @endif
                @if ($suspendedAccounts > 0)
                    <div class="dash-attention__row">
                        <span class="dash-attention__dot dash-attention__dot--danger" aria-hidden="true"></span>
                        <div class="dash-attention__copy">
                            <p class="dash-attention__title">{{ __('Suspended Accounts') }} · {{ $suspendedAccounts }}</p>
                            <p class="dash-attention__desc">{{ __('Requires attention') }}</p>
                        </div>
                        <a href="{{ route('accounts.index', ['status' => 'suspended']) }}" class="table-action table-action--primary dash-attention__action">{{ __('View') }}</a>
                    </div>
                @endif
                @if ($unverifiedAccounts > 0)
                    <div class="dash-attention__row">
                        <span class="dash-attention__dot dash-attention__dot--warning" aria-hidden="true"></span>
                        <div class="dash-attention__copy">
                            <p class="dash-attention__title">{{ __('Unverified Accounts:') }} {{ $unverifiedAccounts }}</p>
                            <p class="dash-attention__desc">{{ __('Pending') }}</p>
                        </div>
                        <a href="{{ route('accounts.index', ['status' => 'unverified']) }}" class="table-action table-action--primary dash-attention__action">{{ __('View') }}</a>
                    </div>
                @endif
                @if ($failedJobs > 0)
                    <div class="dash-attention__row">
                        <span class="dash-attention__dot dash-attention__dot--danger" aria-hidden="true"></span>
                        <div class="dash-attention__copy">
                            <p class="dash-attention__title">{{ __('Failed jobs') }} · {{ $failedJobs }}</p>
                            <p class="dash-attention__desc">{{ __('Failing') }}</p>
                        </div>
                        <a href="{{ route('logs.index') }}" class="table-action table-action--primary dash-attention__action">{{ __('View') }}</a>
                    </div>
                @endif
                @if ($pendingJobs > 0)
                    <div class="dash-attention__row">
                        <span class="dash-attention__dot dash-attention__dot--warning" aria-hidden="true"></span>
                        <div class="dash-attention__copy">
                            <p class="dash-attention__title">{{ __('Pending jobs') }} · {{ $pendingJobs }}</p>
                            <p class="dash-attention__desc">{{ __('Pending') }}</p>
                        </div>
                        <a href="{{ route('logs.index') }}" class="table-action table-action--primary dash-attention__action">{{ __('View') }}</a>
                    </div>
                @endif
                @if (! $cacheConnected)
                    <div class="dash-attention__row">
                        <span class="dash-attention__dot dash-attention__dot--warning" aria-hidden="true"></span>
                        <div class="dash-attention__copy">
                            <p class="dash-attention__title">{{ __('Cache') }} · {{ __('Disconnected') }}</p>
                            <p class="dash-attention__desc">{{ $databaseStatus['cache']['type'] ?? __('Unknown') }}</p>
                        </div>
                    </div>
                @endif
                @if ($attentionCount === 0)
                    <div class="dash-attention__empty">
                        <span class="dash-attention__dot dash-attention__dot--success" aria-hidden="true"></span>
                        <span>{{ __('No action required') }}</span>
                    </div>
                @endif
            </div>
        </section>

        {{-- Section 2: KPI grid + composition spark (state mix from loaded stats) --}}
        <section class="dash-section" aria-label="{{ __('Dashboard statistics') }}">
            <div class="dash-section__head">
                <div>
                    <p class="dash-section__eyebrow">{{ __('Dashboard statistics') }}</p>
                    <h2 class="dash-section__title">{{ __('License mix') }}</h2>
                </div>
                <p class="dash-section__meta">{{ __(':ratio% currently active', ['ratio' => $activeRatio]) }}</p>
            </div>

            <div class="ops-metrics page-load-stagger tabular-nums" data-dashboard-stat-grid>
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
            </div>

            <div class="dash-spark" role="img" aria-label="{{ __('License mix') }}">
                <span class="dash-spark__seg--active" style="width: {{ $activeShare }}%"></span>
                <span class="dash-spark__seg--expired" style="width: {{ $expiredShare }}%"></span>
                <span class="dash-spark__seg--other" style="width: {{ $otherShare }}%"></span>
            </div>
            <div class="dash-spark__caption">
                <span>{{ __('Active') }} {{ $activeShare }}%</span>
                <span>{{ __('Expired') }} {{ $expiredShare }}%</span>
                <span>{{ __('Accounts') }} · {{ $totalAccounts }}</span>
            </div>
        </section>

        {{-- Section 3: recent activity + collapsed infra footnote --}}
        <section class="dash-section" aria-label="{{ __('Recent activity') }}">
            <div class="dash-section__head">
                <div>
                    <p class="dash-section__eyebrow">{{ __('Recent activity') }}</p>
                    <h2 class="dash-section__title">{{ __('Last 7 days') }}</h2>
                </div>
                <p class="dash-section__meta">{{ __('New accounts registered') }} · {{ number_format($recentActivity['new_accounts'] ?? 0) }}</p>
            </div>

            <article class="ops-panel" data-dashboard-card="recent-activity">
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

            <details class="dash-infra" data-dashboard-database>
                <summary>{{ __('Infra details') }} · {{ $databaseStatus['database']['driver'] ?? __('Unknown') }} · {{ $databaseStatus['uptime']['formatted'] ?? __('Unknown') }}</summary>
                <div class="ops-panel__meta">
                    {{ $databaseStatus['database']['name'] ?? __('Unknown') }} · {{ number_format($databaseStatus['database']['size_mb'] ?? 0, 2) }} {{ __('MB') }} · {{ __('Cache') }} ({{ $databaseStatus['cache']['type'] ?? __('Unknown') }}) · {{ $cacheConnected ? __('Connected') : __('Disconnected') }}
                </div>
            </details>
        </section>
    </div>
</x-app-sidebar-layout>
