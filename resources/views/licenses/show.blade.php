@php
    use App\Enums\LicensePrivilege;
    use App\Enums\LicenseStatus;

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
<x-app-sidebar-layout>
    <x-slot name="header">
        <span class="font-mono">{{ $license->key }}</span>
    </x-slot>

    <x-slot name="subheader">
        {{ __('License record and lifecycle') }}
    </x-slot>

    <x-slot name="actions">
        @if ($isAdmin ?? false)
            <a href="{{ route('licenses.edit', $license) }}" class="btn btn-primary btn-sm">{{ __('Edit') }}</a>
        @endif
        <a href="{{ route('licenses.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to List') }}</a>
    </x-slot>

    <div class="ops-page" data-page="licenses-show">
        <section class="ops-signals" aria-label="{{ __('License state') }}">
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Status') }}</span>
                <span class="ops-signal__value">
                    <x-status-badge :status="$licenseBadgeStatuses[$license->status->value] ?? 'default'" :text="$license->getStatusTextAttribute()" />
                </span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Privilege') }}</span>
                <span class="ops-signal__value">{{ $license->getPrivilegeTextAttribute() }}</span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Expires') }}</span>
                <span class="ops-signal__value">
                    {{ $license->expires_at->format('Y-m-d') }}
                    @if ($license->isActive() && ! $license->isExpired())
                        <span class="ops-panel__meta">{{ __('in :days days', ['days' => $license->daysUntilExpiry()]) }}</span>
                    @elseif ($license->isExpired())
                        <span class="ops-panel__meta">{{ __('Expired') }}</span>
                    @endif
                </span>
            </div>
        </section>

        <div class="ops-split">
            <section class="ops-panel" aria-label="{{ __('Basic Information') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Basic Information') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('License Key') }}</span>
                        <span class="ops-kv__value min-w-0">
                            <button
                                type="button"
                                class="badge badge-default table-inline-copy max-w-full justify-start"
                                title="{{ $license->key }}"
                                aria-label="{{ __('Copy full license key') }}"
                                data-copy-value="{{ $license->key }}"
                                onclick="copyTextValue(this)">
                                <span class="table-truncate table-truncate-lg font-mono text-xs">{{ $license->key }}</span>
                            </button>
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Created At') }}</span>
                        <span class="ops-kv__value">{{ $license->created_at->format('Y-m-d H:i:s') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Created From IP') }}</span>
                        <span class="ops-kv__value table-code">{{ $license->created_from_ip ?? __('N/A') }}</span>
                    </div>
                </div>
            </section>

            <section class="ops-panel" aria-label="{{ __('Assignment & Expiration') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Assignment & Expiration') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Assigned To') }}</span>
                        <span class="ops-kv__value">
                            @if ($license->account)
                                {{ $license->account->username }}
                            @else
                                {{ __('Unassigned') }}
                            @endif
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Activated At') }}</span>
                        <span class="ops-kv__value">{{ $license->activated_at?->format('Y-m-d H:i:s') ?? __('Not activated') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Expires At') }}</span>
                        <span class="ops-kv__value">{{ $license->expires_at->format('Y-m-d H:i:s') }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Suspended At') }}</span>
                        <span class="ops-kv__value">{{ $license->suspended_at?->format('Y-m-d H:i:s') ?? __('Never') }}</span>
                    </div>
                </div>
            </section>
        </div>

        @if ($license->notes)
            <section class="ops-panel" aria-label="{{ __('Administrator Notes') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Administrator Notes') }}</h3>
                </div>
                <p class="ops-panel__meta whitespace-pre-wrap text-sm">{{ $license->notes }}</p>
            </section>
        @endif

        @if ($isAdmin ?? false)
            <section class="ops-panel" aria-label="{{ __('Admin Actions') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Admin Actions') }}</h3>
                </div>
                <div class="flex flex-wrap gap-2">
                    @if ($license->canActivate())
                        <form action="{{ route('licenses.activate', $license) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">{{ __('Activate') }}</button>
                        </form>
                    @endif

                    @if ($license->status->canSuspend())
                        <form action="{{ route('licenses.suspend', $license) }}" method="POST">
                            @csrf
                            <input type="hidden" name="suspension_reason" value="{{ __('Administrative action') }}">
                            <button type="submit" class="btn btn-secondary btn-sm">{{ __('Suspend') }}</button>
                        </form>
                    @endif

                    @if ($license->status->canReactivate())
                        <form action="{{ route('licenses.reactivate', $license) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">{{ __('Reactivate') }}</button>
                        </form>
                    @endif

                    @if ($license->status->canUpgrade())
                        <button type="button" class="btn btn-secondary btn-sm" onclick="showUpgradeModal()">{{ __('Upgrade') }}</button>
                    @endif

                    @if ($license->status->canRevoke())
                        <form action="{{ route('licenses.revoke', $license) }}" method="POST">
                            @csrf
                            <input type="hidden" name="revocation_reason" value="{{ __('Administrative action') }}">
                            <button type="submit" class="btn btn-danger btn-sm">{{ __('Revoke') }}</button>
                        </form>
                    @endif

                    <button type="button" onclick="showExtendModal()" class="btn btn-secondary btn-sm">{{ __('Extend Expiration') }}</button>
                </div>
            </section>
        @endif

        @if (! ($isAdmin ?? false) && $license->canActivate() && ! $license->used_by)
            <section class="ops-panel" aria-label="{{ __('Available Actions') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Available Actions') }}</h3>
                </div>
                <form action="{{ route('licenses.activate', $license) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('Activate This License') }}</button>
                </form>
            </section>
        @endif

        @if ($isAdmin ?? false)
            <x-modal name="upgrade-modal">
                <div class="p-6">
                    <h3 class="card-modal-title mb-4 text-lg font-medium">{{ __('Upgrade License') }}</h3>
                    <form action="{{ route('licenses.upgrade', $license) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="new_privilege" class="form-label mb-1">{{ __('New Privilege Level') }}</label>
                            <select name="new_privilege" id="new_privilege" class="form-select">
                                @foreach (LicensePrivilege::options() as $value => $label)
                                    @if ($value > $license->privilege->value)
                                        <option value="{{ $value }}">{{ ucfirst($label) }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="upgrade_notes" class="form-label mb-1">{{ __('Upgrade Notes') }}</label>
                            <textarea name="upgrade_notes" id="upgrade_notes" rows="2" class="form-textarea"></textarea>
                        </div>
                        <div class="flex justify-end gap-2">
                            <x-secondary-button type="button" x-on:click="show = false">{{ __('Cancel') }}</x-secondary-button>
                            <x-primary-button type="submit">{{ __('Upgrade License') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </x-modal>

            <x-modal name="extend-modal">
                <div class="p-6">
                    <h3 class="card-modal-title mb-4 text-lg font-medium">{{ __('Extend Expiration') }}</h3>
                    <form action="{{ route('licenses.extend', $license) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="days" class="form-label mb-1">{{ __('Days to Add') }}</label>
                            <input type="number" name="days" id="days" min="1" max="365"
                                value="30" class="form-input w-full">
                        </div>
                        <div class="flex justify-end gap-2">
                            <x-secondary-button type="button" x-on:click="show = false">{{ __('Cancel') }}</x-secondary-button>
                            <x-primary-button type="submit">{{ __('Extend Expiration') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            </x-modal>

            <script>
                function showUpgradeModal() {
                    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'upgrade-modal' }));
                }

                function showExtendModal() {
                    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'extend-modal' }));
                }
            </script>
        @endif
    </div>
</x-app-sidebar-layout>
