{{-- Conventional console sidebar: 240px fixed left, raised surface.
     Logo + product name top, text nav grouped under mono uppercase
     section labels, utility cluster at the bottom. --}}
@php
    $canAdmin = Auth::user()->isAdmin();
    $isLicensed = Auth::user()->isLicensed();
@endphp
<aside id="app-sidebar" x-cloak data-sidebar-shell
    class="sidebar fixed inset-y-0 left-0 z-50 flex flex-col lg:z-40"
    :data-open="sidebarOpen.toString()"
    aria-label="{{ __('Primary navigation') }}">

    <!-- Sidebar top: logo + product name, mobile close -->
    <div class="sidebar-top">
        <a href="{{ route('dashboard') }}" class="sidebar-brand"
            aria-label="{{ __('Go to dashboard') }}">
            <x-application-logo class="block h-7 w-7 shrink-0 fill-current" />
            <span class="sidebar-brand-name truncate font-semibold">
                {{ config('app.name', 'Laravel') }}
            </span>
        </a>

        <button type="button" x-ref="sidebarCloseButton" @click="closeSidebar()"
            class="sidebar-close-btn inline-flex lg:hidden" aria-label="{{ __('Close navigation menu') }}">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Module navigation: icon + label links under mono section labels -->
    <nav class="sidebar-nav" data-sidebar-nav-panel aria-label="{{ __('Primary navigation') }}">
        <div class="sidebar-section">
            <p class="sidebar-section-label font-mono">{{ __('Overview') }}</p>

            <x-sidebar-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" :icon="'home'" @click="closeSidebar()">
                {{ __('Dashboard') }}
            </x-sidebar-nav-link>
        </div>

        @if ($canAdmin || $isLicensed)
            <div class="sidebar-section">
                <p class="sidebar-section-label font-mono">{{ __('Manage') }}</p>

                @if ($canAdmin)
                    <x-sidebar-nav-link :href="route('accounts.index')" :active="request()->routeIs('accounts.*')" :icon="'users'" @click="closeSidebar()">
                        {{ __('Accounts') }}
                    </x-sidebar-nav-link>
                @endif

                <x-sidebar-nav-link :href="route('licenses.index')" :active="request()->routeIs('licenses.*')" :icon="'key'" @click="closeSidebar()">
                    {{ __('Licenses') }}
                </x-sidebar-nav-link>

                @if ($isLicensed)
                    <x-sidebar-nav-link :href="route('devices.index')" :active="request()->routeIs('devices.*')" :icon="'desktop'" @click="closeSidebar()">
                        {{ __('Devices') }}
                    </x-sidebar-nav-link>
                @endif

                @if ($isLicensed)
                    <x-sidebar-nav-link :href="route('packages.index')" :active="request()->routeIs('packages.*')" :icon="'package'" @click="closeSidebar()">
                        {{ __('Packages') }}
                    </x-sidebar-nav-link>
                @endif
            </div>
        @endif

        @if ($canAdmin)
            <div class="sidebar-section">
                <p class="sidebar-section-label font-mono">{{ __('System') }}</p>

                <x-sidebar-nav-link :href="route('sessions.index')" :active="request()->routeIs('sessions.*')" :icon="'server'" @click="closeSidebar()">
                    {{ __('Sessions') }}
                </x-sidebar-nav-link>

                <x-sidebar-nav-link :href="route('logs.index')" :active="request()->routeIs('logs.*')" :icon="'document-text'" @click="closeSidebar()">
                    {{ __('Logs') }}
                </x-sidebar-nav-link>

                <x-sidebar-nav-link :href="route('api-signing-keys.index')" :active="request()->routeIs('api-signing-keys.*')" :icon="'shield'" @click="closeSidebar()">
                    {{ __('Signing Keys') }}
                </x-sidebar-nav-link>
            </div>
        @endif
    </nav>

    <!-- Bottom utility cluster: theme, language, avatar, logout -->
    <div class="sidebar-bottom" data-sidebar-account>
        <x-dark-mode-toggle variant="icon" class="sidebar-bottom-btn" />

        @php
            $supportedLocales = (array) config('app.supported_locales', []);
            $currentLocale = app()->getLocale();
            $localeValues = array_keys($supportedLocales);
            $initialLocaleIndex = array_search($currentLocale, $localeValues, true);
            $initialLocaleIndex = is_int($initialLocaleIndex) ? $initialLocaleIndex : 0;
        @endphp

        <form method="POST" action="{{ route('profile.update-locale') }}" class="sidebar-language-form"
            x-data="{
                localeMenuOpen: false,
                activeLocaleIndex: {{ $initialLocaleIndex }},
                localeOptions() {
                    return Array.from(this.$el.querySelectorAll('[data-locale-option]'));
                },
                focusLocaleOption(index) {
                    const options = this.localeOptions();

                    if (!options.length) {
                        return;
                    }

                    const normalizedIndex = (index + options.length) % options.length;

                    this.activeLocaleIndex = normalizedIndex;

                    this.$nextTick(() => {
                        options[normalizedIndex]?.focus();
                    });
                },
                openLocaleMenu() {
                    this.localeMenuOpen = true;
                    this.focusLocaleOption(this.activeLocaleIndex);
                },
                closeLocaleMenu(returnFocus = true) {
                    this.localeMenuOpen = false;

                    if (returnFocus) {
                        this.$nextTick(() => {
                            this.$refs.localeTrigger?.focus();
                        });
                    }
                },
                focusNextLocaleOption() {
                    this.focusLocaleOption(this.activeLocaleIndex + 1);
                },
                focusPreviousLocaleOption() {
                    this.focusLocaleOption(this.activeLocaleIndex - 1);
                },
                selectLocale(value, index) {
                    this.$refs.localeInput.value = value;
                    this.activeLocaleIndex = index;
                    this.closeLocaleMenu(false);
                    this.$el.submit();
                }
            }" @click.outside="closeLocaleMenu(false)" @keydown.escape.window="closeLocaleMenu()"
            data-sidebar-language-row>
            @csrf
            @method('patch')

            <span id="sidebar-locale-label" class="sr-only">{{ __('Language') }}</span>

            <div class="sidebar-language-control">
                <button type="button" class="sidebar-bottom-btn sidebar-language-trigger font-mono" data-sidebar-language-trigger
                    aria-haspopup="listbox" x-ref="localeTrigger" :aria-expanded="localeMenuOpen.toString()"
                    aria-labelledby="sidebar-locale-label" aria-controls="sidebar-locale-menu"
                    title="{{ __('Language') }}: {{ $supportedLocales[$currentLocale] ?? strtoupper($currentLocale) }}"
                    @click="localeMenuOpen ? closeLocaleMenu(false) : openLocaleMenu()"
                    @keydown.down.prevent="openLocaleMenu()"
                    @keydown.up.prevent="openLocaleMenu()">
                    {{ strtoupper($currentLocale) }}
                </button>

                <input x-ref="localeInput" id="sidebar-locale-select" type="hidden" name="locale"
                    value="{{ $currentLocale }}">
                <div id="sidebar-locale-menu" class="sidebar-language-menu" data-sidebar-language-menu x-cloak
                    x-show="localeMenuOpen" x-transition.opacity role="listbox" aria-labelledby="sidebar-locale-label"
                    @keydown.down.prevent="focusNextLocaleOption()" @keydown.up.prevent="focusPreviousLocaleOption()"
                    @keydown.home.prevent="focusLocaleOption(0)"
                    @keydown.end.prevent="focusLocaleOption(localeOptions().length - 1)">
                    @if (count($supportedLocales) === 0)
                        <button type="button" class="sidebar-language-option is-active" role="option" aria-selected="true" disabled>
                            <span>{{ strtoupper($currentLocale) }}</span>
                        </button>
                    @endif
                    @foreach ($supportedLocales as $value => $label)
                        @php
                            $index = array_search($value, $localeValues, true);
                        @endphp
                        <button type="button"
                            class="sidebar-language-option {{ $currentLocale === $value ? 'is-active' : '' }}"
                            data-locale-option role="option" :tabindex="activeLocaleIndex === {{ $index }} ? 0 : -1"
                            :aria-selected="(activeLocaleIndex === {{ $index }}).toString()"
                            @focus="activeLocaleIndex = {{ $index }}"
                            @click="selectLocale('{{ $value }}', {{ $index }})"
                            @keydown.enter.prevent="selectLocale('{{ $value }}', {{ $index }})"
                            @keydown.space.prevent="selectLocale('{{ $value }}', {{ $index }})">
                            <span>{{ $label }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </form>

        <a href="{{ route('profile.edit') }}" class="sidebar-avatar-link" aria-label="{{ __('Profile') }}"
            title="{{ __('Profile') }}">
            <span class="user-avatar user-avatar-sm">
                {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
            </span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-bottom-btn" aria-label="{{ __('Log out') }}" title="{{ __('Log out') }}">
                <x-icon name="logout" class="h-4 w-4" />
            </button>
        </form>
    </div>
</aside>
