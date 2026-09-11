<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="landing-page">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Help & FAQ') }} · {{ config('app.name', 'Laravel') }}</title>
    <meta name="description"
        content="{{ __('Answers about license keys, device binding, HWID reset cooldown, and account verification.') }}">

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
        {{ __('Skip to help content') }}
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
                    <x-landing-topnav current="help" />
                    <div class="landing-toggle-shell inline-flex items-center rounded-full p-1.5">
                        <x-dark-mode-toggle />
                    </div>
                </div>
            </header>

            <section class="landing-fade-up mt-10 max-w-4xl" style="animation-delay: 90ms;">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[rgb(var(--landing-glow))]">
                    {{ __('Help & FAQ') }}
                </p>
                <h1 class="landing-display mt-4 text-[2.75rem] font-semibold leading-[1.02] sm:text-[4rem]">
                    {{ __('Stuck? Fix it yourself in minutes.') }}
                </h1>
                <p class="mt-6 max-w-2xl text-base leading-8 text-[rgb(var(--landing-muted))] sm:text-lg">
                    {{ __('Every routine failure below maps to a real console rule. No support ticket needed - read the reason, then take the action on the right screen.') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('guide') }}"
                        class="landing-focus-ring landing-action-primary inline-flex items-center gap-2 rounded-xl px-7 py-3 text-sm font-semibold transition duration-300 hover:-translate-y-0.5">
                        {{ __('Read the redemption guide') }}
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}"
                            class="landing-focus-ring landing-action-secondary inline-flex items-center gap-2 rounded-xl px-7 py-3 text-sm font-medium text-[rgb(var(--landing-muted))] transition duration-300 hover:-translate-y-0.5 hover:text-[rgb(var(--landing-ink))]">
                            {{ __('Sign In') }}
                        </a>
                    @endif
                </div>
            </section>

            <section class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 170ms;" aria-labelledby="help-keys-heading">
                <x-landing-section-head :kicker="__('License keys')" :title="__('Why a key is rejected.')" titleId="help-keys-heading"
                    :description="__('Activation only accepts unused keys. Anything else is rejected with a reason - match yours below.')" />

                <div class="mt-6 grid gap-3">
                    <x-landing-faq :question="__('My key format is reported as invalid. What should I check?')" :open="true">
                        {{ __('Keys are five groups of five uppercase characters separated by dashes. Copy the key exactly as sold - lowercase is uppercased automatically, but missing dashes, extra spaces, or a wrong character will fail validation. Open Licenses and paste the full key again.') }}
                    </x-landing-faq>
                    <x-landing-faq :question="__('It says the key is assigned to another account. Can I reuse it?')">
                        {{ __('No. A key bound to another account cannot be redeemed again. Contact the seller if you believe the key was resold - the console cannot move a key between accounts.') }}
                    </x-landing-faq>
                    <x-landing-faq :question="__('It says I already have an active license at the same level. What does that mean?')">
                        {{ __('An account cannot hold two active licenses at the same privilege level, and it cannot downgrade to a lower level. You can only activate a higher-privilege key, which retires the current license as upgraded in the same transaction.') }}
                    </x-landing-faq>
                    <x-landing-faq :question="__('What about expired, suspended, revoked, or upgraded keys?')">
                        {{ __('Only unused keys can be activated. Active, suspended, revoked, expired, or already-upgraded keys are rejected. Upgrade-only keys cannot be activated alone - they upgrade an existing license instead.') }}
                    </x-landing-faq>
                </div>
            </section>

            <section class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 250ms;" aria-labelledby="help-devices-heading">
                <x-landing-section-head :kicker="__('Devices')" :title="__('Switch machines without support.')" titleId="help-devices-heading"
                    :description="__('One account holds one active device binding. Your hardware ID is stored only as a SHA-256 hash.')" />

                <div class="mt-6 grid gap-3">
                    <x-landing-faq :question="__('How do I move to a new PC?')">
                        {{ __('Open Devices, unbind the current device, then sign in on the new machine. The new device binds automatically and sessions on the old device are closed instantly.') }}
                    </x-landing-faq>
                    <x-landing-faq :question="__('When should I use HWID reset instead of unbind?')">
                        {{ __('Unbind is enough for a normal machine switch. Use HWID reset only when the binding is broken - it unbinds every device on the account and deletes all sessions, and it becomes available again 72 hours after the last reset.') }}
                    </x-landing-faq>
                    <x-landing-faq :question="__('Why can I not see Devices or Packages after signing in?')">
                        {{ __('Devices and Packages require a verified email plus an effective license of at least standard privilege. Activate a key first, verify your email, then reopen the page.') }}
                    </x-landing-faq>
                </div>
            </section>

            <section class="landing-section-anchor landing-fade-up mt-10 lg:mt-12" style="animation-delay: 310ms;" aria-labelledby="help-account-heading">
                <x-landing-section-head :kicker="__('Account')" :title="__('Sign-in and verification problems.')" titleId="help-account-heading"
                    :description="__('Registration needs a username, email, and password. Sign-in is throttled after repeated failures.')" />

                <div class="mt-6 grid gap-3">
                    <x-landing-faq :question="__('I did not receive the verification email. What now?')">
                        {{ __('Check spam first, then request a new verification link from the verification notice page. The link expires - use the newest email, not an older one.') }}
                    </x-landing-faq>
                    <x-landing-faq :question="__('Too many login attempts - how long must I wait?')">
                        {{ __('Sign-in is temporarily blocked after 5 failed attempts for the same email and IP address. Wait for the countdown shown on the login form, then try again with the correct password.') }}
                    </x-landing-faq>
                </div>
            </section>

            <footer class="landing-fade-up mt-10 flex flex-col gap-4 border-t border-[rgb(var(--landing-line)/0.75)] pt-6 text-sm text-[rgb(var(--landing-muted))] sm:flex-row sm:items-center sm:justify-between lg:mt-12" style="animation-delay: 390ms;">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }} &middot; {{ __('License activation & self-service') }}</p>
            </footer>
        </main>
    </div>
</body>

</html>
