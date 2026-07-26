<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Software Packages') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Release channels and the latest stable build') }}
    </x-slot>

    @if (Auth::user()->isAdmin())
        <x-slot name="actions">
            <a href="{{ route('packages.upload') }}" class="btn btn-primary btn-sm gap-2">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('Add New Package') }}
            </a>
            <a href="{{ route('packages.manage') }}" class="btn btn-secondary btn-sm">
                {{ __('Manage Packages') }}
            </a>
        </x-slot>
    @endif

    @php
        $showDevStats = Auth::user()->hasTesterAccess();
        $latestStable = $stats['latest_stable'] ?? null;
        $hasChannelFilter = filled(request('channel'));
    @endphp

    <div class="ops-page list-deck" data-page="packages-index">
        <section class="ops-metrics" aria-label="{{ __('Package statistics') }}">
            <x-ops-metric :label="__('Total Releases')" :value="$stats['total_releases'] ?? 0" />
            <x-ops-metric :label="__('Stable')" :value="$stats['stable_releases'] ?? 0" />
            @if ($showDevStats)
                <x-ops-metric :label="__('Dev')" :value="$stats['dev_releases'] ?? 0" />
            @endif
            <x-ops-metric :label="__('Latest Stable')" :value="$latestStable?->version ?? __('None')" />
        </section>

        <section class="ops-panel" data-latest-package-panel aria-label="{{ __('Latest stable release') }}">
            @if ($latestStable)
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Version') }} {{ $latestStable->version }}</h3>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge status="active" :text="__('Stable')" />
                            <span class="badge badge-info">{{ __('Latest') }}</span>
                            @if ($latestStable->virus_detection_url)
                                <x-status-badge status="verified" :text="__('Verified')" />
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('packages.show', $latestStable) }}" class="btn btn-primary btn-sm">
                            {{ __('View Details') }}
                        </a>

                        @if ($canDownload ?? false)
                            <a href="{{ route('packages.download', ['release' => $latestStable->id]) }}" class="btn btn-secondary btn-sm">
                                {{ __('Download') }}
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Released') }}</span>
                        <span class="ops-kv__value">
                            {{ $latestStable->created_at ? $latestStable->created_at->format('Y-m-d H:i:s') : __('Unknown') }}
                            @if ($latestStable->created_at)
                                <span class="ops-panel__meta">{{ $latestStable->created_at->diffForHumans() }}</span>
                            @endif
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Security verification') }}</span>
                        <span class="ops-kv__value">
                            @if ($latestStable->virus_detection_url)
                                {{ __('Verified') }}
                            @else
                                {{ __('Not available') }}
                            @endif
                        </span>
                    </div>
                </div>

                @if ($latestStable->changelog)
                    <div class="form-divider">
                        <p class="ops-panel__meta mb-2">{{ __('Changelog') }}</p>
                        <div class="max-w-none text-sm leading-6">
                            {!! nl2br(e($latestStable->changelog)) !!}
                        </div>
                    </div>
                @endif
            @else
                <div class="table-empty-state px-6 py-12 text-center">
                    <x-icon name="cube" class="table-empty-icon" />
                    <p class="table-empty-title">{{ __('No stable releases available yet.') }}</p>
                    <p class="table-empty-copy">{{ __('Publish a stable build to populate this spotlight surface.') }}</p>
                </div>
            @endif
        </section>

        @if (Auth::user()->isAdmin())
            <section class="ops-workspace list-plane" data-packages-admin-panel aria-label="{{ __('All package releases') }}">
                <x-filter-box class="ops-bar" :action="route('packages.index')" :title="__('Filter releases')">
                    <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-12">
                        <div class="md:col-span-5">
                            <x-filter-dropdown
                                id="channel"
                                name="channel"
                                :label="__('Release Channel')"
                                :value="request('channel')"
                                :submit-on-select="true"
                                :options="[
                                    '' => __('All Channels'),
                                    'stable' => __('Stable'),
                                    'dev' => __('Development'),
                                ]"
                            />
                        </div>

                        <div class="space-y-2 md:col-span-7 filter-box-actions">
                            <div class="form-actions-cluster">
                                <button type="submit" class="btn btn-primary btn-sm flex-1 justify-center gap-2 md:flex-none">
                                    <x-icon name="search" class="h-4 w-4" />
                                    {{ __('Apply Filter') }}
                                </button>

                                @if ($hasChannelFilter)
                                    <a href="{{ route('packages.index') }}" class="btn btn-secondary btn-sm justify-center gap-2">
                                        <x-icon name="reset" class="h-4 w-4" />
                                        {{ __('Reset Filter') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($hasChannelFilter)
                        <div class="active-filters" data-active-filters>
                            <div class="active-filters__header">
                                <div class="active-filters__copy">
                                    <p class="active-filters__title">{{ __('Active Filters') }}</p>
                                </div>
                                <a href="{{ route('packages.index') }}" class="active-filters__clear">
                                    {{ __('Clear All') }}
                                </a>
                            </div>

                            <div class="active-filters__list">
                                <x-filter-badge :label="__('Channel:').' '.(request('channel') === 'dev' ? __('Development') : __('Stable'))" color="green" :removeUrl="request()->fullUrlWithQuery(['channel' => null])" />
                            </div>
                        </div>
                    @endif
                </x-filter-box>

                <x-table :headers="[__('Version'), __('Channel'), __('Released'), __('Hash'), __('Actions')]" :emptyColspan="5" compact="true" ariaLabel="{{ __('Packages table') }}">
                    @forelse ($releases as $release)
                        <tr class="table-row">
                            <td class="table-cell-primary">
                                <div class="table-stack table-stack-tight">
                                    <div class="table-title text-sm">{{ $release->version }}</div>
                                    <div class="table-meta">{{ __('Release ID:') }} {{ $release->id }}</div>
                                </div>
                            </td>

                            <td class="table-cell">
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$release->release_channel === 'stable' ? 'active' : 'info'" :text="ucfirst($release->release_channel)" />

                                    @if ($release->version === ($latestStable?->version ?? null))
                                        <span class="badge badge-info">{{ __('Latest') }}</span>
                                    @endif
                                </div>
                            </td>

                            <td class="table-cell">
                                @if ($release->created_at)
                                    <div class="table-stack table-stack-tight">
                                        <div>{{ $release->created_at->format('Y-m-d H:i') }}</div>
                                        <div class="table-meta">{{ $release->created_at->diffForHumans() }}</div>
                                    </div>
                                @else
                                    <span class="table-meta">{{ __('Unknown') }}</span>
                                @endif
                            </td>

                            <td class="table-cell">
                                @if ($release->virus_detection_url)
                                    <div class="table-stack table-stack-tight">
                                        <x-status-badge status="verified" :text="__('Available')" />
                                        <div class="table-meta">{{ __('Verification link published') }}</div>
                                    </div>
                                @else
                                    <span class="badge badge-default">{{ __('None') }}</span>
                                @endif
                            </td>

                            <td class="table-cell text-right">
                                <div class="table-actions">
                                    <a href="{{ route('packages.show', $release) }}" class="table-action table-action--primary">
                                        {{ __('Details') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-row">
                            <td colspan="5" class="table-empty">
                                <div class="table-empty-state">
                                    <x-icon name="cube" class="table-empty-icon" />
                                    <p class="table-empty-title">{{ __('No packages found.') }}</p>
                                    <p class="table-empty-copy">{{ __('Try removing the current channel filter to surface more releases.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </x-table>

                <div class="ops-foot">
                    <x-pagination :paginator="$releases" />
                </div>
            </section>
        @endif
    </div>
</x-app-sidebar-layout>
