<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="landing-page">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Redemption guide') }} · {{ config('app.name', 'Laravel') }}</title>
    <meta name="description"
        content="{{ __('How to redeem a card-key license: register, activate your key, bind a device, and download the client.') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700|ibm-plex-mono:400,500,600&display=swap" rel="stylesheet" />

    @include('components.theme-init-script')

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

</head>

<body class="landing-body min-h-screen bg-[rgb(var(--landing-bg))] text-[rgb(var(--landing-ink))] antialiased transition-colors duration-300">
    <a href="#main-content"
        class="landing-focus-ring sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-[rgb(var(--landing-ink))] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-[rgb(var(--landing-bg))]">
        {{ __('Skip to guide content') }}
    </a>

    <div class="landing-grain landing-hero-mesh relative isolate overflow-hidden">
        <div class="landing-grid-overlay pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -left-20 top-[-8rem] h-80 w-80 rounded-full bg-[rgb(var(--landing-brand)/0.18)] blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-12 h-96 w-96 rounded-full bg-[rgb(var(--landing-accent-2)/0.12)] blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-[-7rem] left-1/3 h-96 w-96 rounded-full bg-[rgb(var(--landing-accent)/0.12)] blur-3xl"></div>

        <main id="main-content" class="mx-auto max-w-7xl px-6 pb-14 pt-10 sm:px-10 lg:px-12 lg:pb-20 lg:pt-14">
            <header class="landing-fade-up flex flex-wrap items-center justify-between gap-4" style="animation-delay: 20ms;">
                <div class="inline-flex items-center gap-3">
                    <span class="landing-display text-3xl font-semibold tracking-wide">{{ config('app.name') }}</span>
                    <span class="landing-pill rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-[rgb(var(--landing-muted))]">
                        {{ __('License activation & self-service') }}
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <x-landing-topnav current="guide" />
                    <div class="landing-toggle-shell inline-flex items-center rounded-full p-1.5">
                        <x-dark-mode-toggle />
                    </div>
                </div>
            </header>

            <section class="landing-fade-up mt-10 max-w-4xl" style="animation-delay: 90ms;">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[rgb(var(--landing-glow))]">
                    {{ __('Redemption guide') }}
                </p>
                <h1 class="landing-display mt-4 text-[2.75rem] font-semibold leading-[1.02] sm:text-[4rem]">
                    {{ __('From marketplace key to running app.') }}
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-8 text-[rgb(var(--landing-muted))] sm:text-lg">
                    {{ __('License keys are sold through third-party card-key marketplaces. This console only redeems keys you already own: register, activate, bind one device, download the client.') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="landing-focus-ring landing-action-primary inline-flex items-center gap-2 rounded-xl px-7 py-3 text-sm font-semibold transition duration-300 hover:-translate-y-0.5">
                            {{ __('Create Account') }}
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                    <a href="{{ route('help') }}"
                        class="landing-focus-ring landing-action-secondary inline-flex items-center gap-2 rounded-xl px-7 py-3 text-sm font-medium text-[rgb(var(--landing-muted))] transition duration-300 hover:-translate-y-0.5 hover:text-[rgb(var(--landing-ink))]">
                        {{ __('Read the FAQ') }}
                    </a>
                </div>
            </section>

            <section class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 170ms;" aria-labelledby="guide-steps-heading">
                <x-landing-section-head :kicker="__('Three steps')" :title="__('Register, activate, download.')" titleId="guide-steps-heading"
                    :description="__('The whole journey is self-service. Each step below maps to one screen inside the console.')" />

                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <x-landing-step :label="__('01 · Register an account')" :description="__('Sign up with username, email, and password. Verify your email before signing in - accounts without a verified email cannot use the console.')" />
                    <x-landing-step :label="__('02 · Activate your key')" :description="__('Open Licenses and enter the key from your purchase. Keys are uppercase, five groups of five, and only unused keys can be activated.')" />
                    <x-landing-step :label="__('03 · Download and bind')" :description="__('Open Packages, download the latest stable client, and sign in. Your first device binds automatically - one device at a time.')" />
                </div>
            </section>

            <section class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 250ms;" aria-labelledby="guide-key-heading">
                <div class="landing-panel rounded-[2rem] p-6 sm:p-7">
                    <x-landing-section-head :kicker="__('Key format')" :title="__('What a valid key looks like.')" titleId="guide-key-heading"
                        :description="__('Copy it exactly as sold. Lowercase input is uppercased automatically before validation.')" />

                    <p class="landing-display mt-6 rounded-2xl border border-[rgb(var(--landing-line))] bg-[rgb(var(--landing-surface-soft))] px-4 py-3 text-center font-mono text-sm tracking-[0.12em] sm:text-base">XXXXX-XXXXX-XXXXX-XXXXX-XXXXX</p>

                    <ul class="mt-6 grid gap-3 text-sm leading-6 sm:grid-cols-2">
                        <li class="landing-panel-soft rounded-2xl px-4 py-3">{{ __('Five groups of five characters, separated by dashes.') }}</li>
                        <li class="landing-panel-soft rounded-2xl px-4 py-3">{{ __('Only unused keys can be activated - active, suspended, revoked, expired, or upgraded keys are rejected.') }}</li>
                        <li class="landing-panel-soft rounded-2xl px-4 py-3">{{ __('A key assigned to another account cannot be redeemed again.') }}</li>
                        <li class="landing-panel-soft rounded-2xl px-4 py-3">{{ __('Upgrade-only keys cannot be activated alone - they upgrade an existing license.') }}</li>
                    </ul>
                </div>
            </section>

            <section class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 310ms;" aria-labelledby="guide-devices-heading">
                <x-landing-section-head :kicker="__('Devices')" :title="__('One device at a time, self-service recovery.')" titleId="guide-devices-heading"
                    :description="__('Your hardware ID is stored only as a SHA-256 hash - never as plaintext. Switching machines never needs support.')" />

                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    <x-landing-feature-card :kicker="__('Bind')" :title="__('First sign-in binds')" :description="__('Sign in on the client and the current machine binds to your account automatically.')" :meta="__('One active binding')" />
                    <x-landing-feature-card :kicker="__('Unbind')" :title="__('Move machines instantly')" :description="__('Unbind the current device from the Devices page, then sign in on the new machine. Sessions on the old device are closed.')" :meta="__('Instant · Self-service')" />
                    <x-landing-feature-card :kicker="__('Reset')" :title="__('HWID reset cooldown')" :description="__('A hardware ID reset unbinds everything and clears sessions. It becomes available again 72 hours after the last reset.')" :meta="__('72-hour cooldown')" />
                </div>
            </section>

            <footer class="landing-fade-up mt-10 flex flex-col gap-4 border-t border-[rgb(var(--landing-line)/0.75)] pt-6 text-sm text-[rgb(var(--landing-muted))] sm:flex-row sm:items-center sm:justify-between lg:mt-12" style="animation-delay: 390ms;">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }} &middot; {{ __('License activation & self-service') }}</p>
            </footer>
        </main>
    </div>
</body>

</html>
