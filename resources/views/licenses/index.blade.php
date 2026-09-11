@php use App\Enums\LicenseStatus; @endphp
<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Licenses') }}
    </x-slot>

    <x-slot name="subheader">
        {{ $isAdmin ?? false ? __('Status, ownership, and activation') : __('Your assigned keys') }}
    </x-slot>

    @if ($isAdmin ?? false)
        <x-slot name="actions">
            <a href="{{ route('licenses.create') }}" class="btn btn-primary btn-sm gap-2">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('Create') }}
            </a>
        </x-slot>
    @endif

    @php
        $hasAdminFilters = request()->filled('status') || request()->filled('privilege') || request()->filled('search');

        // Map integer enum values to semantic badge names (Signal Console status semantics).
        $licenseBadgeStatuses = [
            LicenseStatus::UNUSED->value => 'default',
            LicenseStatus::ACTIVE->value => 'success',
            LicenseStatus::SUSPENDED->value => 'danger',
            LicenseStatus::EXPIRED->value => 'default',
            LicenseStatus::UPGRADED->value => 'upgrade',
            LicenseStatus::REVOKED->value => 'danger',
        ];
    @endphp

    <div class="ops-page" data-page="licenses-index">
        @if (Auth::user()->isAdmin())
            @php
                $expiredCount = (int) ($statistics['expired'] ?? 0);
            @endphp
            <section class="dash-section" aria-label="{{ __('License statistics') }}">
                <div class="dash-section__head">
                    <div>
                        <p class="dash-section__eyebrow">{{ __('License statistics') }}</p>
                        <h2 class="dash-section__title">{{ __('License mix') }}</h2>
                    </div>
                    <p class="dash-section__meta">{{ __('Total') }} · {{ $statistics['total'] }}</p>
                </div>

                <div class="ops-metrics page-load-stagger" aria-label="{{ __('License statistics') }}">
                    <x-ops-metric :label="__('Total')" :value="$statistics['total']" />
                    <x-ops-metric :label="__('Active')" :value="$statistics['active']" />
                    <x-ops-metric :label="__('Expired')" :value="$statistics['expired']" />
                    <x-ops-metric :label="__('Unassigned')" :value="$statistics['unassigned']" />
                </div>

                <nav class="dash-presets" aria-label="{{ __('Saved views') }}">
                    <a href="{{ route('licenses.index') }}" class="dash-preset {{ ! $hasAdminFilters ? 'is-active' : '' }}">{{ __('All') }}</a>
                    <a href="{{ route('licenses.index', ['status' => 'active']) }}" class="dash-preset {{ request('status') === 'active' ? 'is-active' : '' }}">{{ __('Active') }}</a>
                    <a href="{{ route('licenses.index', ['status' => 'expired']) }}" class="dash-preset {{ request('status') === 'expired' ? 'is-active' : '' }}">{{ __('Recently expired') }}</a>
                    <a href="{{ route('licenses.index', ['status' => 'suspended']) }}" class="dash-preset {{ request('status') === 'suspended' ? 'is-active' : '' }}">{{ __('Suspended') }}</a>
                </nav>

                <div class="dash-attention">
                    @if ($expiredCount > 0)
                        <div class="dash-attention__row">
                            <span class="dash-attention__dot dash-attention__dot--danger" aria-hidden="true"></span>
                            <div class="dash-attention__copy">
                                <p class="dash-attention__title">{{ __('Expired licenses') }} · {{ $expiredCount }}</p>
                                <p class="dash-attention__desc">{{ __('Requires attention') }}</p>
                            </div>
                            <a href="{{ route('licenses.index', ['status' => 'expired']) }}" class="table-action table-action--primary dash-attention__action">{{ __('View') }}</a>
                        </div>
                    @endif
                    @if ($expiredCount === 0)
                        <div class="dash-attention__empty">
                            <span class="dash-attention__dot dash-attention__dot--success" aria-hidden="true"></span>
                            <span>{{ __('No action required') }}</span>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        <section class="ops-workspace" data-licenses-panel>
            @if (! ($isAdmin ?? false))
                <div class="ops-bar space-y-4" data-license-activation-panel>
                    <div class="space-y-1">
                        <h3 class="ops-panel__title">{{ __('Activate license') }}</h3>
                        <p class="ops-panel__meta max-w-3xl">
                            {{ __('Enter your license key (XXXXX-XXXXX-XXXXX-XXXXX-XXXXX).') }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('licenses.activate-by-key') }}" class="space-y-4">
                        @csrf

                        <div class="space-y-2">
                            <label for="license_key" class="form-label">{{ __('License key') }}</label>
                            <input
                                type="text"
                                id="license_key"
                                name="license_key"
                                value="{{ old('license_key') }}"
                                placeholder="{{ __('XXXXX-XXXXX-XXXXX-XXXXX-XXXXX') }}"
                                class="form-input table-code text-center text-sm uppercase tracking-[0.2em] sm:text-base @error('license_key') border-[rgb(var(--color-danger))] @enderror"
                                maxlength="29"
                                required
                            >
                            @error('license_key')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="btn btn-primary btn-sm gap-2">
                                <x-icon name="shield" class="h-4 w-4" />
                                {{ __('Activate') }}
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            @if ($isAdmin ?? false)
                <x-filter-box
                    class="ops-bar"
                    :action="route('licenses.index')"
                    :title="__('Query')"
                >
                    <div class="grid grid-cols-1 items-end gap-3 md:grid-cols-12">
                        <div class="space-y-1 md:col-span-5 xl:col-span-5">
                            <label for="search" class="form-label">{{ __('Search') }}</label>
                            <x-input-with-icon id="search" name="search" type="text" :value="request('search', '')"
                                :placeholder="__('Key or username…')" icon="search" />
                        </div>

                        <div class="md:col-span-3 xl:col-span-2">
                            <x-filter-dropdown
                                id="status"
                                name="status"
                                :label="__('Status')"
                                :value="request('status', '')"
                                :options="['' => __('All')] + collect($statusOptions)
                                    ->mapWithKeys(fn ($optionLabel, $optionValue) => [(string) $optionValue => __($optionLabel)])
                                    ->all()"
                            />
                        </div>

                        <div class="md:col-span-4 xl:col-span-2">
                            <x-filter-dropdown
                                id="privilege"
                                name="privilege"
                                :label="__('Privilege')"
                                :value="request('privilege', '')"
                                :options="['' => __('All')] + collect($privilegeOptions)
                                    ->mapWithKeys(fn ($optionLabel, $optionValue) => [(string) $optionValue => __($optionLabel)])
                                    ->all()"
                            />
                        </div>

                        <div class="filter-box-actions md:col-span-12 xl:col-span-3">
                            <div class="form-actions-cluster">
                                <button type="submit" class="btn btn-primary justify-center gap-2">
                                    <x-icon name="funnel" class="h-4 w-4" />
                                    {{ __('Apply') }}
                                </button>
                                <a href="{{ route('licenses.index') }}" class="btn btn-secondary justify-center gap-2">
                                    <x-icon name="reset" class="h-4 w-4" />
                                    {{ __('Reset') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    @if ($hasAdminFilters)
                        <div class="active-filters" data-active-filters>
                            <div class="active-filters__header">
                                <div class="active-filters__copy">
                                    <p class="active-filters__title">{{ __('Active filters') }}</p>
                                </div>
                                <a href="{{ route('licenses.index') }}" class="active-filters__clear">
                                    {{ __('Clear all') }}
                                </a>
                            </div>

                            <div class="active-filters__list">
                                @if (request()->filled('status'))
                                    @php
                                        $statusValue = request('status');
                                        $statusLabel = $statusOptions[$statusValue] ?? null;
                                    @endphp
                                    @if ($statusLabel)
                                        <x-filter-badge :label="__('Status:').' '.__($statusLabel)" color="blue"
                                            :removeUrl="request()->fullUrlWithQuery(['status' => null])" />
                                    @endif
                                @endif

                                @if (request()->filled('privilege'))
                                    @php
                                        $privilegeValue = request('privilege');
                                        $privilegeLabel = $privilegeOptions[$privilegeValue] ?? null;
                                    @endphp
                                    @if ($privilegeLabel)
                                        <x-filter-badge :label="__('Privilege:').' '.__($privilegeLabel)" color="green"
                                            :removeUrl="request()->fullUrlWithQuery(['privilege' => null])" />
                                    @endif
                                @endif

                                @if (request()->filled('search'))
                                    @php
                                        $searchFilterLabel = __('Search:').' "'.request('search').'"';
                                    @endphp
                                    <x-filter-badge :label="$searchFilterLabel" color="neutral"
                                        :removeUrl="request()->fullUrlWithQuery(['search' => null])" />
                                @endif
                            </div>
                        </div>
                    @endif
                </x-filter-box>
            @endif

            <x-table
                :headers="$isAdmin ?? false ? [__('Key'), __('Account'), __('Privilege'), __('Status'), __('Expires'), __('Actions')] : [__('Key'), __('Privilege'), __('Status'), __('Expires'), __('Actions')]"
                :emptyColspan="$isAdmin ?? false ? 6 : 5"
                compact="true"
                ariaLabel="{{ __('Licenses table') }}"
            >
                @forelse($licenses as $license)
                    <tr class="table-row">
                        <td class="table-cell-primary">
                            <div class="table-stack table-stack-tight min-w-0">
                                <button
                                    type="button"
                                    class="badge badge-default table-inline-copy max-w-full justify-start"
                                    title="{{ $license->key }}"
                                    aria-label="{{ __('Copy full license key') }}"
                                    data-copy-value="{{ $license->key }}"
                                    onclick="copyTextValue(this)"
                                >
                                    <span class="table-truncate table-truncate-lg font-mono text-xs">{{ $license->key }}</span>
                                </button>
                            </div>
                        </td>
                        @if ($isAdmin ?? false)
                            <td class="table-cell">
                                @if ($license->account)
                                    <div class="table-stack table-stack-tight">
                                        <span class="table-title table-truncate table-truncate-md text-sm" title="{{ $license->account->username }}">{{ $license->account->username }}</span>
                                        <span class="table-meta table-truncate table-truncate-md" title="{{ $license->account->email }}">{{ $license->account->email }}</span>
                                    </div>
                                @else
                                    <span class="table-meta">{{ __('Unassigned') }}</span>
                                @endif
                            </td>
                        @endif
                        <td class="table-cell table-cell-fit">
                            <span class="table-title font-mono text-sm">{{ __($license->getPrivilegeTextAttribute()) }}</span>
                        </td>
                        <td class="table-cell table-cell-fit">
                            <x-status-badge :status="$licenseBadgeStatuses[$license->status->value] ?? 'default'" :text="__($license->getStatusTextAttribute())" />
                        </td>
                        <td class="table-cell table-cell-fit">
                            <div class="table-stack table-stack-tight">
                                <span class="table-code" title="{{ $license->expires_at->format('Y-m-d H:i:s') }}">
                                    {{ $license->expires_at->format('Y-m-d') }}
                                </span>
                                @if ($license->isActive() && ! $license->isExpired())
                                    <span class="table-meta">{{ __('In :days days', ['days' => $license->daysUntilExpiry()]) }}</span>
                                @elseif ($license->isExpired())
                                    <span class="table-meta">{{ __('Expired') }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="table-cell table-cell-fit text-right font-medium">
                            <div class="table-actions" aria-label="{{ __('License row actions') }}">
                                <a href="{{ route('licenses.show', $license) }}" class="table-action table-action--primary">
                                    {{ __('View') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="table-row">
                        <td colspan="{{ $isAdmin ?? false ? 6 : 5 }}" class="table-empty">
                            <div class="table-empty-state">
                                <x-icon name="document" class="table-empty-icon" />
                                <p class="table-empty-title">{{ __('No licenses found.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-table>

            <div class="ops-foot">
                <x-pagination :paginator="$licenses" />
            </div>
        </section>
    </div>
</x-app-sidebar-layout>
