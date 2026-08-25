<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="landing-page">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <meta name="description"
        content="{{ __('Activate your license key, manage bound devices, and download the latest client - all in one place.') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=ibm-plex-sans:400,500,600,700|ibm-plex-mono:400,500,600&display=swap" rel="stylesheet" />

    @include('components.theme-init-script')

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

</head>

@php
    $launchDate = \Carbon\CarbonImmutable::parse('2026-03-28');
    $launchDateLabel = $launchDate->locale(app()->getLocale())->isoFormat('ll');

    $heroHighlights = [
        [
            'title' => __('Instant activation'),
            'description' => __('Redeem your card-key license right after sign-up - no waiting on support.'),
        ],
        [
            'title' => __('One-device binding'),
            'description' => __('Each license binds to one PC. Your hardware ID is stored only as a SHA-256 hash.'),
        ],
        [
            'title' => __('Built-in updates'),
            'description' => __('The client checks for stable releases automatically and installs verified packages.'),
        ],
        [
            'title' => __('Self-service recovery'),
            'description' => __('Unbind or reset your device from the console when you switch machines.'),
        ],
    ];

    $signalFeedEntries = [
        [
            'message' => __('v2.8.4 stable released - update from the Packages page.'),
            'elapsed' => __('02m'),
        ],
        [
            'message' => __('Device unbind requests are now processed instantly.'),
            'elapsed' => __('09m'),
        ],
        [
            'message' => __('Scheduled maintenance completed - no action needed.'),
            'elapsed' => __('14m'),
        ],
    ];

    $systemSurfaces = [
        [
            'axis' => __('Feature 01'),
            'title' => __('Licenses'),
            'description' => __('Check your key status, expiry date, and privilege level at any time.'),
            'meta' => __('Activation · Expiry · Privilege tier'),
        ],
        [
            'axis' => __('Feature 02'),
            'title' => __('Devices'),
            'description' => __('Bind your PC, unbind when you switch machines, and reset the hardware ID when things go wrong.'),
            'meta' => __('Binding · Unbinding · HWID reset'),
        ],
        [
            'axis' => __('Feature 03'),
            'title' => __('Packages'),
            'description' => __('Download the latest client and read the changelog before you update.'),
            'meta' => __('Stable channel · Changelogs'),
        ],
        [
            'axis' => __('Feature 04'),
            'title' => __('Activity'),
            'description' => __('Review sign-ins and license events on your account whenever you want.'),
            'meta' => __('Logins · License events'),
        ],
    ];

    $controlHighlights = [
        [
            'title' => __('No waiting on support'),
            'description' => __('Common actions like activation and device reset are fully self-service.'),
        ],
        [
            'title' => __('Transparent history'),
            'description' => __('Every license event on your account is recorded and visible to you.'),
        ],
    ];

    $controlSequenceSteps = [
        [
            'label' => __('01 · Register an account'),
            'description' => __('Sign up with your email and verify it - it takes less than a minute.'),
        ],
        [
            'label' => __('02 · Activate your key'),
            'description' => __('Enter the license key from your purchase to unlock the product.'),
        ],
        [
            'label' => __('03 · Download and bind'),
            'description' => __('Get the latest client from Packages, sign in, and your first device binds automatically.'),
            'span' => 'sm:col-span-2',
            'showProgress' => true,
            'meta' => __('Your hardware ID is stored only as a SHA-256 hash.'),
        ],
    ];

    $trustProtocolCards = [
        [
            'label' => __('Key protection'),
            'title' => __('Your hardware ID is never stored as plaintext'),
            'description' => __('The client sends a hashed device fingerprint; the server stores only the SHA-256 hash and compares hashes - never the raw ID.'),
            'meta' => __('SHA-256 · hash-only storage'),
        ],
        [
            'label' => __('Account safety'),
            'title' => __('Verified email, protected sign-in'),
            'description' => __('Accounts require email verification, and repeated failed sign-in attempts are temporarily blocked.'),
            'meta' => __('Email verification · Sign-in throttling'),
        ],
    ];

    $verificationNotes = [
        __('API responses are cryptographically signed, so the client can verify they come from this server.'),
        __('Update checks require a signed-in session bound to your device.'),
        __('License details are never exposed to other accounts.'),
    ];

    $workflowTracks = [
        [
            'label' => __('For customers'),
            'title' => __('Self-service for everything routine.'),
            'description' => __('Activate keys, manage devices, download releases, and review your own activity - all without contacting anyone.'),
            'meta' => __('Activation · Devices · Downloads · History'),
        ],
        [
            'label' => __('For administrators'),
            'title' => __('Full oversight behind the scenes.'),
            'description' => __('Staff can inspect licenses, devices, sessions, package releases, and audit trails to help you quickly when something needs a human.'),
            'meta' => __('License state · Device recovery · Audit trail'),
        ],
    ];
@endphp

<body class="landing-body min-h-screen bg-[rgb(var(--landing-bg))] text-[rgb(var(--landing-ink))] antialiased transition-colors duration-300">
    <a href="#main-content"
        class="landing-focus-ring sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-full focus:bg-[rgb(var(--landing-ink))] focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-[rgb(var(--landing-bg))]">
        {{ __('Skip to homepage content') }}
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

                <div class="landing-toggle-shell inline-flex items-center rounded-full p-1.5">
                    <x-dark-mode-toggle />
                </div>
            </header>

            <section class="mt-10 grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-end">
                <div class="landing-fade-up" style="animation-delay: 90ms;">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[rgb(var(--landing-glow))]">
                        {{ __('Licenses · Devices · Package Releases · Event Logs') }}
                    </p>
                    <h1 class="landing-display mt-4 max-w-4xl text-[2.75rem] font-semibold leading-[1.02] sm:text-[4rem] lg:text-[5rem]">
                        {{ __('Your license, your device - activated in minutes.') }}
                    </h1>
                    <p class="mt-6 max-w-2xl text-base leading-8 text-[rgb(var(--landing-muted))] sm:text-lg">
                        {{ __('Bought a license key? Create an account, activate it, and download the client. Device binding protects your key with a hashed hardware ID, and self-service tools let you move devices whenever you need to.') }}
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="landing-focus-ring landing-action-primary inline-flex items-center gap-2 rounded-xl px-7 py-3 text-sm font-semibold text-[rgb(var(--landing-ink))] transition duration-300 hover:-translate-y-0.5">
                                {{ __('Open Dashboard') }}
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @else
                            @if (Route::has('login'))
                                <a href="{{ route('login') }}"
                                    class="landing-focus-ring landing-action-primary inline-flex items-center gap-2 rounded-xl px-7 py-3 text-sm font-semibold text-[rgb(var(--landing-ink))] transition duration-300 hover:-translate-y-0.5">
                                    {{ __('Sign In') }}
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class="landing-focus-ring landing-action-secondary inline-flex items-center gap-2 rounded-xl px-7 py-3 text-sm font-medium text-[rgb(var(--landing-muted))] transition duration-300 hover:-translate-y-0.5 hover:text-[rgb(var(--landing-ink))]">
                                    {{ __('Create Account') }}
                                </a>
                            @endif
                        @endauth
                    </div>

                    <dl class="mt-8 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($heroHighlights as $highlight)
                            <div class="landing-panel-soft rounded-2xl p-4">
                                <dt class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ $highlight['title'] }}</dt>
                                <dd class="mt-2 text-sm leading-6 text-[rgb(var(--landing-ink))]">{{ $highlight['description'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <aside class="landing-fade-up landing-section-anchor" style="animation-delay: 170ms;" id="signal"
                    x-data="landingSignalBoard({
                        locale: @js(app()->getLocale()),
                        launchLabel: @js($launchDateLabel),
                        driftWord: @js(__('drift')),
                        staticMotionLabel: @js(__('Static when reduced motion is enabled')),
                        refreshLabelPrefix: @js(__('Refreshes every')),
                        refreshLabelSuffix: @js(__('seconds')),
                    })"
                    aria-labelledby="signal-heading">
                    <div class="landing-panel-strong rounded-2xl p-6 sm:p-7">
                        <div class="flex items-center justify-between">
                            <div>
                                <p id="signal-heading" class="text-xs font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-muted))]">{{ __('Platform snapshot') }}</p>
                                <p class="mt-2 text-sm leading-6 text-[rgb(var(--landing-muted))]">{{ __('An illustrative preview of how your license and device information appears inside the console.') }}</p>
                            </div>
                            <span class="landing-pill-accent inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold text-[rgb(var(--landing-accent))]">
                                <span class="landing-status-dot h-2 w-2 rounded-full bg-[rgb(var(--landing-accent))]" aria-hidden="true"></span>
                                {{ __('Illustrative') }}
                            </span>
                        </div>
                        <div class="mt-5 grid gap-4">
                            <article class="landing-panel-metric rounded-2xl p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ __('Active Licenses') }}</p>
                                    <span class="landing-pill rounded-full px-2.5 py-1 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-glow))]">{{ __('Protected') }}</span>
                                </div>
                                <p class="landing-display mt-1 text-4xl font-semibold text-[rgb(var(--landing-ink))]"
                                    x-text="formatNumber(animated.activeLicenses)">2,314</p>
                                <p class="mt-2 text-xs leading-5 text-[rgb(var(--landing-muted))]">
                                    <span x-text="formatPercent(animated.coverageRate)">84.0%</span>
                                    {{ __('of issued seats are currently active across customer accounts.') }}
                                </p>
                                <div class="landing-progress-track mt-3 h-2 rounded-full">
                                    <div class="h-2 rounded-full bg-[rgb(var(--landing-brand))] transition-[width] duration-1000 ease-out"
                                        :style="`width: ${animated.coverageRate}%`"
                                        style="width: 84%"></div>
                                </div>
                                <div class="mt-3 flex flex-wrap items-center gap-2 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-muted))]">
                                    <span class="landing-pill rounded-full px-2.5 py-1">
                                        +<span x-text="stats.activeLicenses.todayChange">0</span>
                                        {{ __('today') }}
                                    </span>
                                    <span class="landing-pill rounded-full px-2.5 py-1 text-[rgb(var(--landing-glow))]">
                                        {{ __('Since') }} <span x-text="launchLabel()">{{ $launchDateLabel }}</span>
                                    </span>
                                </div>
                            </article>
                            <div class="grid grid-cols-2 gap-3">
                                <article class="landing-panel-metric rounded-2xl p-4">
                                    <p class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ __('Bound Devices') }}</p>
                                    <p class="landing-display mt-1 text-3xl font-semibold text-[rgb(var(--landing-brand))]"
                                        x-text="formatNumber(animated.boundDevices)">9,847</p>
                                    <p class="mt-2 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-muted))]">
                                        {{ __('today') }} +<span x-text="stats.boundDevices.todayChange">0</span>
                                        · {{ __('midnight') }} +<span x-text="stats.boundDevices.projectedChange">0</span>
                                    </p>
                                </article>
                                <article class="landing-panel-metric rounded-2xl p-4">
                                    <p class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ __('Update Success') }}</p>
                                    <p class="landing-display mt-1 text-3xl font-semibold text-[rgb(var(--landing-accent))]"
                                        x-text="formatPercent(animated.deploySuccess)">99.2%</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-2 text-[0.65rem] font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-muted))]">
                                        <span class="landing-pill-accent rounded-full px-2.5 py-1 transition-colors duration-300"
                                            :class="{
                                                'text-[rgb(var(--landing-accent))]': stats.deploySuccess.direction === 'up',
                                                'text-[rgb(var(--landing-brand))]': stats.deploySuccess.direction === 'down',
                                                'text-[rgb(var(--landing-muted))]': stats.deploySuccess.direction === 'steady',
                                            }"
                                            x-text="driftLabel()">+0.0% drift</span>
                                    </div>
                                </article>
                            </div>
                            <article class="landing-panel rounded-2xl p-4">
                                <p class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ __('Latest Announcements') }}</p>
                                <ul class="mt-3 grid gap-3 text-sm leading-6 text-[rgb(var(--landing-ink))]">
                                    @foreach ($signalFeedEntries as $entry)
                                        <li
                                            @class([
                                                'flex items-start justify-between gap-4',
                                                'border-b border-[rgb(var(--landing-line)/0.4)] pb-3' => ! $loop->last,
                                            ])>
                                            <span>{{ $entry['message'] }}</span>
                                            <span class="shrink-0 text-[rgb(var(--landing-muted))]">{{ $entry['elapsed'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </article>
                        </div>
                    </div>
                </aside>
            </section>

            <section id="systems" class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 250ms;"
                aria-labelledby="systems-heading">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[rgb(var(--landing-glow))]">{{ __('Core Features') }}</p>
                        <h2 id="systems-heading" class="landing-display mt-3 text-4xl font-semibold leading-tight sm:text-5xl">{{ __('Four tools. One home.') }}</h2>
                    </div>
                    <p class="max-w-xl text-sm leading-7 text-[rgb(var(--landing-muted))] sm:text-right">{{ __('Everything you need to manage your license: key status, device binding, downloads, and your activity history.') }}</p>
                </div>

                <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($systemSurfaces as $surface)
                        <article class="landing-panel rounded-3xl p-5">
                            <p class="text-xs uppercase tracking-[0.14em] text-[rgb(var(--landing-muted))]">{{ $surface['axis'] }}</p>
                            <p class="landing-display mt-2 text-3xl font-semibold">{{ $surface['title'] }}</p>
                            <p class="mt-2 text-sm leading-6 text-[rgb(var(--landing-muted))]">{{ $surface['description'] }}</p>
                            <p class="mt-4 text-xs uppercase tracking-[0.14em] text-[rgb(var(--landing-glow))]">{{ $surface['meta'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section id="control"
                class="landing-section-anchor landing-fade-up landing-panel mt-10 rounded-[2.2rem] p-6 lg:mt-12 lg:p-8"
                style="animation-delay: 310ms;" aria-labelledby="control-heading">
                <div class="grid gap-8 lg:grid-cols-[1fr_1.15fr]">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[rgb(var(--landing-glow))]">{{ __('How it works') }}</p>
                        <h2 id="control-heading" class="landing-display mt-3 text-4xl font-semibold leading-tight sm:text-5xl">{{ __('From license key to running app in three steps.') }}</h2>
                        <p class="mt-4 text-sm leading-7 text-[rgb(var(--landing-muted))] sm:text-base">{{ __('Register, activate, download - the whole journey is self-service, and every step keeps your license secure.') }}</p>
                        <dl class="mt-6 grid gap-3 sm:grid-cols-2">
                            @foreach ($controlHighlights as $highlight)
                                <div class="landing-panel-soft rounded-2xl p-4">
                                    <dt class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ $highlight['title'] }}</dt>
                                    <dd class="mt-2 text-sm leading-6 text-[rgb(var(--landing-ink))]">{{ $highlight['description'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($controlSequenceSteps as $step)
                            <div
                                @class([
                                    'landing-panel-soft rounded-2xl p-4',
                                    $step['span'] ?? null,
                                ])>
                                <p class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ $step['label'] }}</p>
                                <p @class([
                                    'mt-2 text-sm leading-6',
                                    'text-[rgb(var(--landing-ink))]' => $step['showProgress'] ?? false,
                                ])>{{ $step['description'] }}</p>

                                @if ($step['showProgress'] ?? false)
                                    <div class="landing-progress-track mt-3 h-2 rounded-full">
                                        <div class="landing-rainbow-bar h-2 w-11/12 rounded-full"></div>
                                    </div>
                                    <p class="mt-2 text-xs text-[rgb(var(--landing-muted))]">{{ $step['meta'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="trust" class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 340ms;"
                aria-labelledby="trust-heading">
                <div class="grid gap-6 lg:grid-cols-[0.92fr_1.08fr] lg:items-start">
                    <div class="landing-panel rounded-[2rem] p-6 sm:p-7">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[rgb(var(--landing-glow))]">{{ __('Security & Privacy') }}</p>
                        <h2 id="trust-heading" class="landing-display mt-3 text-4xl font-semibold leading-tight sm:text-5xl">{{ __('Your device identity is protected by design.') }}</h2>
                        <p class="mt-4 text-sm leading-7 text-[rgb(var(--landing-muted))] sm:text-base">{{ __('We collect only what is needed to enforce your license: a hashed device fingerprint, sign-in history, and license events. No plaintext hardware IDs, ever.') }}</p>
                        <ul class="mt-6 grid gap-3 text-sm leading-6 text-[rgb(var(--landing-ink))]">
                            @foreach ($verificationNotes as $note)
                                <li class="landing-panel-soft rounded-2xl px-4 py-3">{{ $note }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="grid gap-3">
                        @foreach ($trustProtocolCards as $card)
                            <article class="landing-panel-soft rounded-[1.8rem] p-5 sm:p-6">
                                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-glow))]">{{ $card['label'] }}</p>
                                <h3 class="landing-display mt-3 text-3xl font-semibold leading-tight">{{ $card['title'] }}</h3>
                                <p class="mt-3 text-sm leading-7 text-[rgb(var(--landing-ink))] sm:text-base">{{ $card['description'] }}</p>
                                <p class="mt-4 text-xs uppercase tracking-[0.14em] text-[rgb(var(--landing-muted))]">{{ $card['meta'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="workflow" class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 360ms;"
                aria-labelledby="workflow-heading">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[rgb(var(--landing-glow))]">{{ __('Who uses this?') }}</p>
                        <h2 id="workflow-heading" class="landing-display mt-3 text-4xl font-semibold leading-tight sm:text-5xl">{{ __('Customers self-serve; staff keep oversight.') }}</h2>
                    </div>
                    <p class="max-w-xl text-sm leading-7 text-[rgb(var(--landing-muted))] sm:text-right">{{ __('Routine actions are self-service for customers, while administrators stay available for anything that needs a human.') }}</p>
                </div>

                <div class="mt-6 grid gap-3 lg:grid-cols-2">
                    @foreach ($workflowTracks as $track)
                        <article class="landing-panel rounded-2xl p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-glow))]">{{ $track['label'] }}</p>
                            <h3 class="landing-display mt-3 text-3xl font-semibold leading-tight">{{ $track['title'] }}</h3>
                            <p class="mt-3 text-sm leading-7 text-[rgb(var(--landing-muted))] sm:text-base">{{ $track['description'] }}</p>
                            <p class="mt-4 text-xs uppercase tracking-[0.14em] text-[rgb(var(--landing-ink))]">{{ $track['meta'] }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <footer class="landing-fade-up mt-10 flex flex-col gap-4 border-t border-[rgb(var(--landing-line)/0.75)] pt-6 text-sm text-[rgb(var(--landing-muted))] sm:flex-row sm:items-center sm:justify-between lg:mt-12" style="animation-delay: 390ms;">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }} &middot; {{ __('License activation & self-service') }}</p>
            </footer>
        </main>
    </div>
</body>

</html>
