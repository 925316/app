<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Device Management') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('One active binding per account; unbind or reset before attaching new hardware') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('devices.index') }}" class="btn btn-secondary btn-sm">{{ __('View History') }}</a>
    </x-slot>

    @php
        $unbindDeviceConfirmation = __('Are you sure you want to unbind this device?');
        $resetHwidConfirmation = __('Are you sure you want to reset your HWID? This will allow you to bind a new device.');
        $currentDeviceShortHwid = $currentDevice?->hwid_hash
            ? \Illuminate\Support\Str::limit($currentDevice->hwid_hash, 32, '...')
            : null;
    @endphp

    <div class="ops-page" data-page="devices-manage">
        @php
            // The manage route already gates on an active license, so step 01 is always done here.
            $funnelHasDevice = $currentDevice !== null;
        @endphp

        <section class="dash-section" aria-label="{{ __('Your next step') }}" data-funnel-mini>
            <div class="dash-section__head">
                <div>
                    <p class="dash-section__eyebrow">{{ __('Your next step') }}</p>
                    <h2 class="dash-section__title">{{ $funnelHasDevice ? __('Download the client') : __('Bind a device') }}</h2>
                </div>
            </div>

            <div class="dash-funnel">
                <div class="dash-funnel__step is-done">
                    <span class="dash-funnel__index">01</span>
                    <p class="dash-funnel__name">{{ __('Activate a key') }}</p>
                    <p class="dash-funnel__hint">{{ __('Paste the key from your purchase to unlock the product') }}</p>
                </div>
                <div class="dash-funnel__step {{ $funnelHasDevice ? 'is-done' : 'is-next' }}">
                    <span class="dash-funnel__index">02</span>
                    <p class="dash-funnel__name">{{ __('Bind a device') }}</p>
                    <p class="dash-funnel__hint">{{ __('One device at a time - sign in on the client and it binds automatically') }}</p>
                </div>
                <div class="dash-funnel__step {{ $funnelHasDevice ? 'is-next' : '' }}">
                    <span class="dash-funnel__index">03</span>
                    <p class="dash-funnel__name">{{ __('Download the client') }}</p>
                    <p class="dash-funnel__hint">{{ __('Grab the latest stable build from Packages') }}</p>
                    @if ($funnelHasDevice)
                        <a href="{{ route('packages.index') }}" class="btn btn-primary btn-sm gap-2 self-start">
                            {{ __('Download') }}
                        </a>
                    @endif
                </div>
            </div>
        </section>

        <section class="ops-panel" aria-label="{{ __('Currently bound device') }}">
            @if ($currentDevice)
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="ops-panel__head">
                        <h3 class="ops-panel__title">
                            <span title="{{ $currentDevice->hwid_hash }}" class="cursor-help break-all font-mono tabular-nums">
                                {{ $currentDeviceShortHwid }}
                            </span>
                        </h3>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge status="active" :text="__('Bound')" />
                        </div>
                    </div>

                    <form action="{{ route('devices.unbind') }}" method="POST" onsubmit="return confirm('{{ $unbindDeviceConfirmation }}')">
                        @csrf
                        <x-danger-button class="btn-sm">
                            {{ __('Unbind This Device') }}
                        </x-danger-button>
                    </form>
                </div>

                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Bound at') }}</span>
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
                        <span class="ops-kv__label">{{ __('Country') }}</span>
                        <span class="ops-kv__value">{{ $currentDevice->country_code ?? __('Unknown') }}</span>
                    </div>
                </div>
            @else
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('No device currently attached') }}</h3>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge status="warning" :text="__('No Binding')" />
                    </div>
                </div>

                <p class="ops-panel__meta" data-funnel-empty>
                    {{ __('No device bound yet - bind below, then grab the latest stable build from Packages') }}
                </p>
            @endif
        </section>

        @if (! $currentDevice)
            <section class="ops-panel" aria-label="{{ __('Attach a device') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Attach a device') }}</h3>
                </div>

                <form method="POST" action="{{ route('devices.bind') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="space-y-2 md:col-span-2">
                            <label for="hwid" class="form-label">{{ __('HWID') }}</label>
                            <input type="text" name="hwid" id="hwid" value="{{ old('hwid') }}" class="form-input table-code w-full" placeholder="{{ __('Enter your device HWID string') }}">
                            <x-input-error :messages="$errors->get('hwid')" />
                            <p class="form-note text-xs">
                                {{ __('Your raw HWID string will be hashed on the server side and stored as an irreversible SHA-256 hash.') }}
                            </p>
                        </div>

                        <div class="space-y-2">
                            <label for="ip_address" class="form-label">{{ __('IP Address') }}</label>
                            <input type="text" name="ip_address" id="ip_address" value="{{ old('ip_address', request()->ip()) }}" class="form-input table-code w-full" placeholder="{{ __('Your current IP address') }}">
                            <x-input-error :messages="$errors->get('ip_address')" />
                        </div>

                        <div class="space-y-2">
                            <label for="country_code" class="form-label">{{ __('Country Code (Optional)') }}</label>
                            <input type="text" name="country_code" id="country_code" value="{{ old('country_code') }}" class="form-input w-full uppercase" placeholder="{{ __('e.g., US, CN, JP') }}" maxlength="2">
                            <x-input-error :messages="$errors->get('country_code')" />
                        </div>
                    </div>

                    <div class="form-actions-cluster justify-end">
                        <a href="{{ route('devices.index') }}" class="btn btn-secondary btn-sm gap-2">
                            <x-icon name="reset" class="h-4 w-4" />
                            {{ __('Cancel') }}
                        </a>

                        <x-primary-button class="btn-sm">
                            {{ __('Bind Device') }}
                        </x-primary-button>
                    </div>
                </form>
            </section>
        @endif

        <section class="ops-panel" aria-label="{{ __('HWID reset controls') }}">
            <div class="ops-panel__head">
                <h3 class="ops-panel__title">{{ __('HWID reset controls') }}</h3>
            </div>

            <div>
                <div class="ops-kv">
                    <span class="ops-kv__label">{{ __('HWID reset count') }}</span>
                    <span class="ops-kv__value">{{ $hwidResetCount }}</span>
                </div>
                <div class="ops-kv">
                    <span class="ops-kv__label">{{ __('Last HWID reset') }}</span>
                    <span class="ops-kv__value">
                        {{ $hwidLastReset ? $hwidLastReset->format('Y-m-d H:i') : __('Never') }}
                        @if ($hwidLastReset)
                            <span class="ops-panel__meta">{{ $hwidLastReset->diffForHumans() }}</span>
                        @endif
                    </span>
                </div>
                <div class="ops-kv">
                    <span class="ops-kv__label">{{ __('Can reset HWID') }}</span>
                    <span class="ops-kv__value">
                        <x-status-badge :status="$canResetHwid ? 'active' : 'warning'" :text="$canResetHwid ? __('Yes') : __('No')" />
                    </span>
                </div>
            </div>

            @if ($canResetHwid)
                <p class="ops-panel__meta">
                    {{ __('You can reset your HWID to bind a new device. This is useful if you have changed hardware.') }}
                </p>

                <form action="{{ route('devices.reset-hwid') }}" method="POST" onsubmit="return confirm('{{ $resetHwidConfirmation }}')">
                    @csrf

                    <div class="form-actions-cluster justify-start">
                        <button type="submit" class="btn btn-secondary btn-sm gap-2">
                            <x-icon name="reset" class="h-4 w-4" />
                            {{ __('Reset HWID') }}
                        </button>
                    </div>
                </form>
            @else
                <div class="space-y-3">
                    <x-status-badge status="warning" :text="__('Cooldown active')" />
                    <p class="ops-panel__meta">
                        {{ __('You can only reset HWID every 72 hours. Please wait until') }}
                        {{ $hwidLastReset ? $hwidLastReset->addHours(72)->format('Y-m-d H:i') : __('your first reset') }}.
                    </p>
                </div>
            @endif

            <p class="ops-panel__meta" data-funnel-hwid-hint>
                <a href="{{ route('help') }}#help-devices-heading" class="table-link">{{ __('Learn how HWID resets work') }}</a>
            </p>
        </section>
    </div>
</x-app-sidebar-layout>
