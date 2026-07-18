<x-app-sidebar-layout>
    <x-slot name="header">{{ __('Accounts') }}</x-slot>

    <x-slot name="subheader">
        {{ __('Directory health and access control') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('accounts.create') }}" class="btn btn-primary btn-sm gap-2">
            <x-icon name="plus" class="h-4 w-4" />
            {{ __('Create') }}
        </a>
    </x-slot>

    @php
        $hasFilters = $currentFilters['status'] || $currentFilters['privilege'] || $currentFilters['license_count'] || $currentFilters['search'] || $currentFilters['sort'] !== 'created_at_desc';
    @endphp

    <div class="ops-page list-deck" data-page="accounts-index">
        <section class="ops-metrics" aria-label="{{ __('Account statistics') }}">
            <x-ops-metric :label="__('Total')" :value="$statistics['total']" />
            <x-ops-metric :label="__('Active')" :value="$statistics['active']" />
            <x-ops-metric :label="__('Suspended')" :value="$statistics['suspended']" />
            <x-ops-metric :label="__('Verified')" :value="$statistics['verified']" />
        </section>

        <section class="ops-workspace list-plane" data-accounts-panel>
            <x-filter-box
                class="ops-bar"
                :action="route('accounts.index')"
                :totalCount="$statistics['total']"
                :showTotal="true"
                :title="__('Query')"
            >
                <div class="grid grid-cols-1 items-end gap-3 md:grid-cols-12">
                    <div class="space-y-1 md:col-span-5 xl:col-span-5">
                        <label for="search" class="form-label">{{ __('Search') }}</label>
                        <x-input-with-icon id="search" name="search" type="text" :value="$currentFilters['search']"
                            :placeholder="__('Username, email, or license…')" icon="search" />
                    </div>

                    <div class="md:col-span-3 xl:col-span-2">
                        <x-filter-dropdown
                            id="status"
                            name="status"
                            :label="__('Status')"
                            :value="$currentFilters['status']"
                            :options="[
                                '' => __('All'),
                                'active' => __('Active'),
                                'suspended' => __('Suspended'),
                                'verified' => __('Verified'),
                                'unverified' => __('Unverified'),
                                '2fa-enabled' => __('2FA'),
                            ]"
                        />
                    </div>

                    <div class="md:col-span-4 xl:col-span-2">
                        <x-filter-dropdown
                            id="privilege"
                            name="privilege"
                            :label="__('Privilege')"
                            :value="$currentFilters['privilege']"
                            :options="['' => __('All')] + collect($privilegeOptions)
                                ->reject(fn ($optionLabel, $optionValue) => (string) $optionValue === '')
                                ->mapWithKeys(fn ($optionLabel, $optionValue) => [(string) $optionValue => $optionLabel])
                                ->all()"
                        />
                    </div>

                    <div class="md:col-span-4 xl:col-span-2">
                        <x-filter-dropdown
                            id="license_count"
                            name="license_count"
                            :label="__('Licenses')"
                            :value="$currentFilters['license_count']"
                            :options="[
                                '' => __('Any'),
                                'none' => __('None'),
                                'has' => __('Has'),
                            ]"
                        />
                    </div>

                    <div class="md:col-span-4 xl:col-span-1">
                        <x-filter-dropdown
                            id="sort"
                            name="sort"
                            :label="__('Sort')"
                            :value="$currentFilters['sort']"
                            :options="[
                                'created_at_desc' => __('Newest'),
                                'created_at_asc' => __('Oldest'),
                                'username_asc' => __('Name A–Z'),
                                'username_desc' => __('Name Z–A'),
                                'email_asc' => __('Email A–Z'),
                                'email_desc' => __('Email Z–A'),
                                'last_login_at_desc' => __('Login recent'),
                                'last_login_at_asc' => __('Login oldest'),
                            ]"
                        />
                    </div>

                    <div class="filter-box-actions md:col-span-12 xl:col-span-12">
                        <div class="form-actions-cluster">
                            <button type="submit" class="btn btn-primary btn-sm justify-center gap-2">
                                <x-icon name="search" class="h-4 w-4" />
                                {{ __('Apply') }}
                            </button>
                            <a href="{{ route('accounts.index') }}" class="btn btn-secondary btn-sm justify-center gap-2">
                                <x-icon name="reset" class="h-4 w-4" />
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </div>
                </div>

                @if ($hasFilters)
                    <div class="active-filters" data-active-filters>
                        <div class="active-filters__header">
                            <div class="active-filters__copy">
                                <p class="active-filters__title">{{ __('Active filters') }}</p>
                            </div>
                            <a href="{{ route('accounts.index') }}" class="active-filters__clear">
                                {{ __('Clear all') }}
                            </a>
                        </div>

                        <div class="active-filters__list">
                            @if ($currentFilters['status'])
                                @php
                                    $statusValue = $currentFilters['status'];
                                    $statusLabel = match ($statusValue) {
                                        'active' => __('Active'),
                                        'suspended' => __('Suspended'),
                                        'verified' => __('Verified'),
                                        'unverified' => __('Unverified'),
                                        '2fa-enabled' => __('2FA'),
                                        default => ucfirst($statusValue),
                                    };
                                @endphp
                                <x-filter-badge :label="__('Status:').' '.$statusLabel" color="blue" :removeUrl="request()->fullUrlWithQuery(['status' => null])" />
                            @endif

                            @if ($currentFilters['privilege'])
                                @php
                                    $privilegeValue = $currentFilters['privilege'];
                                    $privilegeLabel = $privilegeOptions[$privilegeValue] ?? null;
                                @endphp

                                @if ($privilegeLabel)
                                    <x-filter-badge :label="__('Privilege:').' '.$privilegeLabel" color="green" :removeUrl="request()->fullUrlWithQuery(['privilege' => null])" />
                                @endif
                            @endif

                            @if ($currentFilters['license_count'])
                                @php
                                    $licenseCountValue = $currentFilters['license_count'];
                                    $licenseCountLabel = match ($licenseCountValue) {
                                        'none' => __('None'),
                                        'has' => __('Has'),
                                        default => ucfirst($licenseCountValue),
                                    };
                                @endphp
                                <x-filter-badge :label="__('Licenses:').' '.$licenseCountLabel" color="orange" :removeUrl="request()->fullUrlWithQuery(['license_count' => null])" />
                            @endif

                            @if ($currentFilters['search'])
                                @php
                                    $searchFilterLabel = __('Search:').' "'.$currentFilters['search'].'"';
                                @endphp
                                <x-filter-badge :label="$searchFilterLabel" color="purple" :removeUrl="request()->fullUrlWithQuery(['search' => null])" />
                            @endif

                            @if ($currentFilters['sort'] !== 'created_at_desc')
                                @php
                                    $sortValue = $currentFilters['sort'];
                                    $sortLabel = match ($sortValue) {
                                        'created_at_desc' => __('Newest'),
                                        'created_at_asc' => __('Oldest'),
                                        'username_asc' => __('Name A–Z'),
                                        'username_desc' => __('Name Z–A'),
                                        'email_asc' => __('Email A–Z'),
                                        'email_desc' => __('Email Z–A'),
                                        'last_login_at_desc' => __('Login recent'),
                                        'last_login_at_asc' => __('Login oldest'),
                                        default => ucfirst($sortValue),
                                    };
                                @endphp
                                <x-filter-badge :label="__('Sort:').' '.$sortLabel" color="yellow" :removeUrl="request()->fullUrlWithQuery(['sort' => null])" />
                            @endif
                        </div>
                    </div>
                @endif
            </x-filter-box>

            <x-table
                :emptyColspan="5"
                compact="true"
                ariaLabel="{{ __('Accounts table') }}"
            >
                <x-slot:headers>
                    <th scope="col" class="table-header-cell">{{ __('Account') }}</th>
                    <th scope="col" class="table-header-cell">{{ __('Access') }}</th>
                    <th scope="col" class="table-header-cell">{{ __('Usage') }}</th>
                    <th scope="col" class="table-header-cell">{{ __('Last login') }}</th>
                    <th scope="col" class="table-header-cell" style="width: 4.5rem;" aria-label="{{ __('Actions') }}"></th>
                </x-slot:headers>

                @foreach ($accounts as $account)
                    <tr class="table-row">
                        <td class="table-cell-primary">
                            <div class="flex items-center gap-3" data-account-cell="identity">
                                <div class="table-avatar">
                                    {{ $account->initials() }}
                                </div>

                                <div class="table-stack table-stack-tight min-w-0">
                                    <div class="table-title table-truncate table-truncate-md text-sm" title="{{ $account->username }}">{{ $account->username }}</div>
                                    <div class="table-meta table-truncate table-truncate-lg" title="{{ $account->email }}">{{ $account->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="table-cell table-cell-fit">
                            <div class="table-stack table-stack-tight" data-account-cell="access">
                                @if ($account->isCurrentlySuspended)
                                    <x-status-badge status="suspended" />
                                @else
                                    <x-status-badge status="active" />
                                @endif

                                <span class="table-meta">{{ $account->email_verified_at ? __('Verified') : __('Unverified') }}</span>

                                @php
                                    $privilege = $account->getPrivilegeLevel();
                                    $privilegeLabel = match ($privilege) {
                                        1 => 'standard',
                                        2 => 'upgrade',
                                        3 => 'ultimate',
                                        6 => 'tester',
                                        7 => 'staff',
                                        default => 'default',
                                    };
                                @endphp

                                <x-status-badge :status="$privilegeLabel" />
                            </div>
                        </td>
                        <td class="table-cell table-cell-fit">
                            <div class="table-stack table-stack-tight" data-account-cell="usage">
                                <div>{{ trans_choice(':count license|:count licenses', $account->licenses_count, ['count' => $account->licenses_count]) }}</div>
                                <div class="table-meta">{{ trans_choice(':count device|:count devices', $account->devices_count, ['count' => $account->devices_count]) }}</div>
                            </div>
                        </td>
                        <td class="table-cell">
                            @if ($account->last_login_at)
                                <div class="table-stack table-stack-tight">
                                    <div>{{ $account->last_login_at->diffForHumans() }}</div>
                                    <div class="table-meta">{{ $account->last_login_at->format('Y-m-d H:i') }}</div>
                                </div>
                            @else
                                <span class="table-meta">{{ __('Never') }}</span>
                            @endif
                        </td>
                        <td class="table-cell table-cell-fit text-right" style="width: 4.5rem;">
                            <div class="flex justify-end" aria-label="{{ __('Account row actions') }}">
                                <a href="{{ route('accounts.show', $account) }}" class="table-action table-action--primary">
                                    {{ __('View') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach

                @if ($accounts->count() === 0)
                    <tr class="table-row">
                        <td colspan="5" class="table-empty">
                            <div class="table-empty-state">
                                <x-icon name="users" class="table-empty-icon" />
                                <p class="table-empty-title">{{ __('No accounts found.') }}</p>
                                <p class="table-empty-copy">{{ __('Adjust filters or reset the query.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endif
            </x-table>

            <div class="ops-foot">
                <x-pagination :paginator="$accounts" />
            </div>
        </section>
    </div>
</x-app-sidebar-layout>
