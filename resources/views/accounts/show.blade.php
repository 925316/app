@php use App\Enums\LicensePrivilege; @endphp
<x-app-sidebar-layout>
    <x-slot name="header">
        {{ $account->username }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Account record, licenses, devices, and activity') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('accounts.edit', $account) }}" class="btn btn-primary btn-sm">{{ __('Edit Account') }}</a>
        <a href="{{ route('accounts.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to Accounts') }}</a>
    </x-slot>

    @php
        $accountPrivilege = LicensePrivilege::tryFrom($account->getPrivilegeLevel());
        $accountPrivilegeLabel = $accountPrivilege?->getLabel() ?? 'default';
        $accountStatusText = $account->isCurrentlySuspended ? __('Suspended') : __('Active');
        $boundDevicesCount = $boundDevices->count();
        $adminUnbindDeviceConfirmation = __('Are you sure you want to unbind this device from the account?');
    @endphp

    <div class="ops-page" data-page="accounts-show">
        <section class="dash-section" aria-label="{{ __('Account statistics') }}">
            <div class="dash-section__head">
                <div>
                    <p class="dash-section__eyebrow">{{ __('Account record, licenses, devices, and activity') }}</p>
                    <h2 class="dash-section__title">{{ __('Account overview') }}</h2>
                </div>
                <p class="dash-section__meta">{{ $accountStatusText }}</p>
            </div>

            <div class="ops-metrics page-load-stagger" aria-label="{{ __('Account statistics') }}">
                <x-ops-metric :label="__('Licenses')" :value="$account->licenses->count()" />
                <x-ops-metric :label="__('Devices')" :value="$account->devices_count" />
                <x-ops-metric :label="__('Bound Devices')" :value="$boundDevicesCount" />
                <x-ops-metric :label="__('HWID Resets')" :value="$account->hwid_reset_count" />
            </div>
        </section>

        <section class="ops-signals" aria-label="{{ __('Account state') }}">
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Status') }}</span>
                <span class="ops-signal__value">
                    <x-status-badge :status="$account->isCurrentlySuspended ? 'suspended' : 'active'" :text="$accountStatusText" />
                </span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Email') }}</span>
                <span class="ops-signal__value">
                    <x-status-badge :status="$account->email_verified_at ? 'verified' : 'unverified'" :text="$account->email_verified_at ? __('Verified') : __('Unverified')" />
                </span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Privilege') }}</span>
                <span class="ops-signal__value">
                    <x-status-badge :status="strtolower($accountPrivilegeLabel)" :text="__($accountPrivilegeLabel)" />
                </span>
            </div>
        </section>

        <div class="ops-split">
            <section class="ops-panel" aria-label="{{ __('Account information') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Account information') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Account ID') }}</span>
                        <span class="ops-kv__value">#{{ $account->id }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Username') }}</span>
                        <span class="ops-kv__value">{{ $account->username }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Email') }}</span>
                        <span class="ops-kv__value break-all">{{ $account->email }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Privilege level') }}</span>
                        <span class="ops-kv__value">{{ __($accountPrivilegeLabel) }}</span>
                    </div>
                </div>
            </section>

            <section class="ops-panel" aria-label="{{ __('Login information') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Login information') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Last login') }}</span>
                        <span class="ops-kv__value">{{ $account->last_login_at ? $account->last_login_at->format('Y-m-d H:i:s') : __('Never') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Last IP address') }}</span>
                        <span class="ops-kv__value table-code">{{ $account->last_ip_address ?? __('N/A') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Registered') }}</span>
                        <span class="ops-kv__value">{{ $account->created_at->format('Y-m-d H:i:s') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('HWID resets') }}</span>
                        <span class="ops-kv__value">
                            {{ $account->hwid_reset_count }}
                            @if ($account->hwid_last_reset_at)
                                <span class="ops-panel__meta">{{ __('Last reset:') }} {{ $account->hwid_last_reset_at->diffForHumans() }}</span>
                            @endif
                        </span>
                    </div>
                </div>
            </section>
        </div>

        <section class="ops-panel" aria-label="{{ __('Account actions') }}">
            <div class="ops-panel__head">
                <h3 class="ops-panel__title">{{ __('Account actions') }}</h3>
            </div>
            <div class="flex flex-wrap gap-3">
                @if ($account->isCurrentlySuspended)
                    <form action="{{ route('accounts.unsuspend', $account) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">{{ __('Unsuspend Account') }}</button>
                    </form>
                @else
                    <button type="button" onclick="openSuspendModal('{{ $account->id }}')" class="btn btn-danger btn-sm">
                        {{ __('Suspend Account') }}
                    </button>
                @endif

                @if (!$account->email_verified_at)
                    <form action="{{ route('accounts.verify-email', $account) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">{{ __('Verify Email') }}</button>
                    </form>
                @endif

                <button type="button" onclick="openResetHwidModal('{{ $account->id }}')" class="btn btn-secondary btn-sm">
                    {{ __('Reset HWID') }}
                </button>

                <form action="{{ route('accounts.destroy', $account) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">{{ __('Delete Account') }}</button>
                </form>
            </div>
        </section>

        <section class="ops-workspace" aria-label="{{ __('Assigned licenses') }}">
            <div class="ops-bar">
                <h3 class="ops-panel__title">{{ __('Assigned licenses') }}</h3>
            </div>
            <x-table :headers="[__('License Key'), __('Privilege'), __('Status'), __('Expires At'), __('Actions')]" :emptyColspan="5" ariaLabel="{{ __('Account licenses table') }}">
                @forelse ($account->licenses as $license)
                    <tr class="table-row">
                        <td class="table-cell-primary whitespace-nowrap">
                            <div class="table-stack table-stack-tight">
                                <div class="table-title font-mono tabular-nums text-sm">{{ $license->key }}</div>
                                <div class="table-meta">{{ __('ID:') }} {{ $license->id }}</div>
                            </div>
                        </td>
                        <td class="table-cell whitespace-nowrap">
                            <x-status-badge :status="strtolower($license->privilege?->getLabel() ?? 'default')" :text="__($license->privilege?->getLabel() ?? 'unknown')" />
                        </td>
                        <td class="table-cell whitespace-nowrap">
                            <x-status-badge :status="strtolower($license->status?->getLabel() ?? 'default')" :text="__($license->status?->getLabel() ?? 'unknown')" />
                        </td>
                        <td class="table-cell whitespace-nowrap">
                            <div class="table-stack table-stack-tight">
                                <div class="font-mono tabular-nums">{{ $license->expires_at ? $license->expires_at->format('Y-m-d H:i:s') : __('N/A') }}</div>
                                @if ($license->expires_at)
                                    <div class="table-meta">{{ $license->expires_at->diffForHumans() }}</div>
                                @endif
                            </div>
                        </td>
                        <td class="table-cell whitespace-nowrap text-right">
                            <div class="table-actions table-actions--nowrap">
                                <a href="{{ route('licenses.show', $license) }}" class="table-action table-action--primary">
                                    {{ __('View') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr class="table-row">
                        <td colspan="5" class="table-empty">
                            <div class="table-empty-state">
                                <x-icon name="document" class="table-empty-icon" />
                                <p class="table-empty-title">{{ __('No licenses found for this account.') }}</p>
                                <p class="table-empty-copy">{{ __('Assigned licenses will appear here once they exist for this account.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </section>

        <section class="ops-workspace" aria-label="{{ __('Registered devices') }}">
            <div class="ops-bar">
                <h3 class="ops-panel__title">{{ __('Registered devices') }}</h3>
            </div>
            <x-table :headers="[__('Device'), __('HWID Hash'), __('Status'), __('First Seen'), __('Last Seen'), __('Bound At'), __('Actions')]" :emptyColspan="7" compact="true" ariaLabel="{{ __('Account devices table') }}">
                @forelse ($account->devices as $device)
                    <tr class="table-row" id="account-device-{{ $device->id }}">
                        <td class="table-cell-primary">
                            <div class="table-stack table-stack-tight">
                                <div class="table-title text-sm">{{ __('Device') }} #{{ $device->id }}</div>
                                <div class="table-meta">{{ $device->device_name ?? __('Unknown device') }}</div>
                            </div>
                        </td>
                        <td class="table-cell">
                            <span class="table-meta table-code table-truncate table-truncate-md" title="{{ $device->hwid_hash ?? __('N/A') }}">
                                {{ $device->hwid_hash ? substr($device->hwid_hash, 0, 16).'...' : __('N/A') }}
                            </span>
                        </td>
                        <td class="table-cell table-cell-fit">
                            @if ($device->bound_at && !$device->unbound_at)
                                <x-status-badge status="active" :text="__('Bound')" />
                            @elseif ($device->unbound_at)
                                <x-status-badge status="suspended" :text="__('Unbound')" />
                            @else
                                <x-status-badge status="default" :text="__('Not Bound')" />
                            @endif
                        </td>
                        <td class="table-cell">
                            @if ($device->first_seen_at)
                                <div class="table-stack table-stack-tight">
                                    <div class="font-mono tabular-nums">{{ $device->first_seen_at->format('Y-m-d H:i:s') }}</div>
                                    <div class="table-meta">{{ $device->first_seen_at->diffForHumans() }}</div>
                                </div>
                            @else
                                <span class="table-meta">{{ __('N/A') }}</span>
                            @endif
                        </td>
                        <td class="table-cell">
                            @if ($device->last_seen_at)
                                <div class="table-stack table-stack-tight">
                                    <div class="font-mono tabular-nums">{{ $device->last_seen_at->format('Y-m-d H:i:s') }}</div>
                                    <div class="table-meta">{{ $device->last_seen_at->diffForHumans() }}</div>
                                </div>
                            @else
                                <span class="table-meta">{{ __('N/A') }}</span>
                            @endif
                        </td>
                        <td class="table-cell">
                            @if ($device->bound_at)
                                <div class="table-stack table-stack-tight">
                                    <div class="font-mono tabular-nums">{{ $device->bound_at->format('Y-m-d H:i:s') }}</div>
                                    <div class="table-meta">{{ $device->bound_at->diffForHumans() }}</div>
                                </div>
                            @else
                                <span class="table-meta">{{ __('N/A') }}</span>
                            @endif
                        </td>
                        <td class="table-cell table-cell-fit text-right">
                            @if ($device->bound_at && ! $device->unbound_at)
                                <div class="table-actions" aria-label="{{ __('Account device row actions') }}">
                                    <form action="{{ route('devices.unbind-admin', $device) }}" method="POST" class="inline" onsubmit="return confirm('{{ $adminUnbindDeviceConfirmation }}')">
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
                        <td colspan="7" class="table-empty">
                            <div class="table-empty-state">
                                <x-icon name="desktop" class="table-empty-icon" />
                                <p class="table-empty-title">{{ __('No devices found for this account.') }}</p>
                                <p class="table-empty-copy">{{ __('Bound and unbound devices will appear here as the account uses the service.') }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-table>
        </section>

        <section class="dash-section" aria-label="{{ __('Account event stream') }}">
            <div class="dash-section__head">
                <div>
                    <p class="dash-section__eyebrow">{{ __('Account record, licenses, devices, and activity') }}</p>
                    <h2 class="dash-section__title">{{ __('Account event stream') }}</h2>
                </div>
                <p class="dash-section__meta">{{ __('Recent Activity') }}</p>
            </div>

            @if ($account->eventLogs->isEmpty())
                <div class="table-empty-state px-6 py-12 text-center">
                    <x-icon name="document" class="table-empty-icon" />
                    <p class="table-empty-title">{{ __('No activity found for this account.') }}</p>
                    <p class="table-empty-copy">{{ __('Recent account events will appear here once they are recorded.') }}</p>
                </div>
            @else
                <details class="dash-infra" open>
                    <summary>{{ __('Account event stream') }} · {{ $account->eventLogs->count() }}</summary>
                    <div>
                        @foreach ($account->eventLogs as $log)
                            @php
                                $eventBadge = match ($log->event_level) {
                                    0 => 'info',
                                    1 => 'warning',
                                    default => 'danger',
                                };
                            @endphp

                            <div class="ops-kv flex-col items-stretch gap-2">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-status-badge :status="$eventBadge" :text="$log->event_type" />
                                        <span class="ops-panel__meta font-mono tabular-nums">{{ $log->created_at->diffForHumans() }}</span>
                                    </div>
                                    <span class="badge badge-default font-mono tabular-nums">{{ __('ID:') }} {{ $log->id }}</span>
                                </div>

                                <pre class="table-code overflow-x-auto whitespace-pre-wrap break-all text-xs">{{ json_encode($log->details, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </div>
                        @endforeach
                    </div>
                </details>
            @endif
        </section>

        <x-modal name="suspend-modal">
            <div class="modal-header">
                <div class="flex items-start gap-4">
                    <span class="card-icon-container icon-red shrink-0">
                        <x-icon name="warning" class="h-6 w-6" />
                    </span>

                    <div class="space-y-1">
                        <h3 class="card-heading text-lg font-semibold">{{ __('Suspend Account') }}</h3>
                    </div>
                </div>
            </div>

            <form id="suspendForm" method="POST">
                @csrf

                <div class="modal-body space-y-4">
                    <p class="card-modal-copy text-sm">{{ __('Enter suspension details for this account.') }}</p>

                    <div class="space-y-2">
                        <label for="suspend_reason" class="form-label">{{ __('Reason') }}</label>
                        <input type="text" name="reason" id="suspend_reason" class="form-input w-full">
                    </div>

                    <div class="space-y-2">
                        <label for="suspend_duration" class="form-label">{{ __('Duration (days) - Optional') }}</label>
                        <input type="number" name="duration" id="suspend_duration" min="1" max="365" class="form-input w-full">
                    </div>
                </div>

                <div class="modal-footer">
                    <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'suspend-modal')">{{ __('Cancel') }}</x-secondary-button>
                    <x-danger-button type="submit">{{ __('Suspend') }}</x-danger-button>
                </div>
            </form>
        </x-modal>

        <x-modal name="reset-hwid-modal">
            <div class="modal-header">
                <div class="flex items-start gap-4">
                    <span class="card-icon-container icon-yellow shrink-0">
                        <x-icon name="warning" class="h-6 w-6" />
                    </span>

                    <div class="space-y-1">
                        <h3 class="card-heading text-lg font-semibold">{{ __('Reset HWID') }}</h3>
                    </div>
                </div>
            </div>

            <form id="resetHwidForm" method="POST">
                @csrf

                <div class="modal-body space-y-4">
                    <p class="card-modal-copy text-sm">{{ __('This will unbind all devices and reset the HWID for this account.') }}</p>
                    <p class="card-modal-copy text-sm font-medium">{{ __('Warning: This action cannot be undone.') }}</p>
                </div>

                <div class="modal-footer">
                    <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'reset-hwid-modal')">{{ __('Cancel') }}</x-secondary-button>
                    <x-primary-button type="submit">{{ __('Reset HWID') }}</x-primary-button>
                </div>
            </form>
        </x-modal>

        <script>
            let suspendAccountId = null;
            let resetHwidAccountId = null;

            function openSuspendModal(accountId) {
                suspendAccountId = accountId;
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'suspend-modal' }));
                document.getElementById('suspendForm').action = `/accounts/${accountId}/suspend`;
            }

            function openResetHwidModal(accountId) {
                resetHwidAccountId = accountId;
                window.dispatchEvent(new CustomEvent('open-modal', { detail: 'reset-hwid-modal' }));
                document.getElementById('resetHwidForm').action = `/accounts/${accountId}/reset-hwid`;
            }
        </script>
    </div>
</x-app-sidebar-layout>
