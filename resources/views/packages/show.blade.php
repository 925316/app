<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Version') }} {{ $release->version }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Release metadata, changelog, and verification') }}
    </x-slot>

    @php
        $deletePackageReleaseConfirmation = __('Are you sure you want to delete this package release? This action cannot be undone.');
        $virusDetectionLinks = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $release->virus_detection_url))));
    @endphp

    <x-slot name="actions">
        @if ($canDownload ?? false && $release->id)
            <a href="{{ route('packages.download', ['release' => $release->id]) }}" class="btn btn-primary btn-sm">{{ __('Download Package') }}</a>
        @endif
        @if ($isAdmin ?? false)
            <a href="{{ route('packages.manage') }}" class="btn btn-secondary btn-sm">{{ __('Manage Packages') }}</a>
        @endif
        <a href="{{ route('packages.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to List') }}</a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">{{ __('Back to Dashboard') }}</a>
    </x-slot>

    @php
        // View-layer channel label mapping: enum value stays untouched.
        $channelLabel = match ($release->release_channel) {
            'stable' => __('Stable'),
            'dev' => __('Dev'),
            default => ucfirst($release->release_channel),
        };
    @endphp

    <div class="ops-page" data-page="packages-show">
        <section class="ops-signals" aria-label="{{ __('Release state') }}">
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Channel') }}</span>
                <span class="ops-signal__value">
                    <x-status-badge :status="$release->release_channel === 'stable' ? 'active' : 'info'" :text="$channelLabel" />
                </span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Released at') }}</span>
                <span class="ops-signal__value">{{ $release->created_at ? $release->created_at->format('Y-m-d H:i') : __('Unknown') }}
                    @if ($release->created_at)
                        <span class="ops-panel__meta">{{ $release->created_at->diffForHumans() }}</span>
                    @endif
                </span>
            </div>
            <div class="ops-signal">
                <span class="ops-signal__label">{{ __('Security verification') }}</span>
                <span class="ops-signal__value">
                    @if (count($virusDetectionLinks) > 0)
                        <x-status-badge status="verified" :text="__('Links available')" />
                    @else
                        <span class="badge badge-default">{{ __('Not available') }}</span>
                    @endif
                </span>
            </div>
        </section>

        <div class="ops-split">
            <section class="ops-panel" aria-label="{{ __('Metadata and delivery') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Metadata and delivery') }}</h3>
                </div>
                <div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Version') }}</span>
                        <span class="ops-kv__value">{{ $release->version }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Release ID:') }}</span>
                        <span class="ops-kv__value">{{ $release->id }}</span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Channel') }}</span>
                        <span class="ops-kv__value">
                            {{ $channelLabel }}
                            <span class="ops-panel__meta">{{ $release->release_channel === 'stable' ? __('Production ready') : __('Testing channel') }}</span>
                        </span>
                    </div>
                    <div class="ops-kv">
                        <span class="ops-kv__label">{{ __('Released at') }}</span>
                        <span class="ops-kv__value">{{ $release->created_at ? $release->created_at->format('Y-m-d H:i:s') : __('Unknown') }}</span>
                    </div>
                </div>
            </section>

            <section class="ops-panel" aria-label="{{ __('Package file location') }}">
                <div class="ops-panel__head">
                    <h3 class="ops-panel__title">{{ __('Package file location') }}</h3>
                    <p class="ops-panel__meta">{{ __('Remote package file') }}</p>
                </div>
                <p class="table-code break-all text-sm">{{ $release->download_url }}</p>

                @if (! ($canDownload ?? false))
                    <p class="ops-panel__meta">{{ __('Download Requires Valid License') }}</p>
                @endif

                <p class="ops-panel__meta" data-funnel-preconditions>
                    {{ __('An active license unlocks this download - make sure a device is bound before running the client') }}
                    <a href="{{ route('devices.manage') }}" class="table-link">{{ __('Devices') }}</a>
                </p>

                @if ($isAdmin ?? false)
                    <div class="form-divider flex flex-wrap gap-2">
                        <button type="button" onclick="showChangelogModal()" class="btn btn-secondary btn-sm">
                            {{ __('Edit Changelog') }}
                        </button>

                        <form action="{{ route('packages.destroy', $release) }}" method="POST" onsubmit="return confirm('{{ $deletePackageReleaseConfirmation }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">{{ __('Delete Release') }}</button>
                        </form>
                    </div>
                @endif
            </section>
        </div>

        <section class="ops-panel" aria-label="{{ __('Changelog') }}">
            <div class="ops-panel__head">
                <h3 class="ops-panel__title">{{ __('Changelog') }}</h3>
            </div>

            @if ($release->changelog)
                <div class="max-w-none text-sm leading-6">
                    {!! nl2br(e($release->changelog)) !!}
                </div>
            @else
                <div class="table-empty-state px-6 py-12 text-center">
                    <x-icon name="document" class="table-empty-icon" />
                    <p class="table-empty-title">{{ __('No changelog has been published yet.') }}</p>
                    <p class="table-empty-copy">{{ __('Use the existing update action to add release notes for this package.') }}</p>
                </div>
            @endif
        </section>

        <section class="ops-panel" aria-label="{{ __('Virus detection links') }}">
            <div class="ops-panel__head">
                <h3 class="ops-panel__title">{{ __('Virus detection links') }}</h3>
            </div>

            @if (count($virusDetectionLinks) > 0)
                <div>
                    @foreach ($virusDetectionLinks as $url)
                        <div class="ops-kv">
                            <span class="ops-kv__label shrink-0">
                                <x-status-badge status="verified" :text="__('Available')" />
                            </span>
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="table-link min-w-0 break-all text-sm">
                                {{ $url }}
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="table-empty-state px-6 py-12 text-center">
                    <x-icon name="shield" class="table-empty-icon" />
                    <p class="table-empty-title">{{ __('No verification links available.') }}</p>
                    <p class="table-empty-copy">{{ __('This release does not currently include external virus detection URLs.') }}</p>
                </div>
            @endif
        </section>

        @if ($isAdmin ?? false)
            <x-modal name="changelog-modal" :show="false" maxWidth="2xl">
                <div class="modal-header">
                    <div class="flex items-start gap-4">
                        <span class="card-icon-container icon-gray shrink-0">
                            <x-icon name="document" class="h-6 w-6" />
                        </span>

                        <div class="space-y-1">
                            <h3 class="card-heading text-lg font-semibold">{{ __('Edit Changelog') }}</h3>
                        </div>
                    </div>
                </div>

                <form action="{{ route('packages.update-changelog', $release) }}" method="POST">
                    @csrf

                    <div class="modal-body space-y-4">
                        <p class="card-modal-copy text-sm">
                            {{ __('Update the existing changelog content without changing the route, field names, or save behavior.') }}
                        </p>

                        <div class="space-y-2">
                            <label for="changelog" class="form-label">{{ __('Changelog') }}</label>
                            <textarea name="changelog" id="changelog" rows="8" class="form-textarea">{{ old('changelog', $release->changelog) }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'changelog-modal')">
                            {{ __('Cancel') }}
                        </x-secondary-button>

                        <x-primary-button class="gap-2">
                            <x-icon name="document" class="h-4 w-4" />
                            {{ __('Update Changelog') }}
                        </x-primary-button>
                    </div>
                </form>
            </x-modal>

            <script>
                function showChangelogModal() {
                    window.dispatchEvent(new CustomEvent('open-modal', { detail: 'changelog-modal' }));
                }

                function hideChangelogModal() {
                    window.dispatchEvent(new CustomEvent('close-modal', { detail: 'changelog-modal' }));
                }
            </script>
        @endif
    </div>
</x-app-sidebar-layout>
