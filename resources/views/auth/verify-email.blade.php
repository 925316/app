<x-guest-layout>
    <div class="space-y-8" data-page="auth-verify-email">
        <x-auth-header title="{{ __('Verify your email to redeem your key') }}" :subtitle="__('Confirm your email, then activate the key from your purchase.')" />

        <x-auth-card>
            <div class="form-stack" data-auth-form="verify-email">
                <div class="auth-hint form-note text-sm">
                    {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                </div>

                <x-auth-session-status :status="session('status') === 'verification-link-sent'
                    ? __('A new verification link has been sent to the email address you provided during registration.')
                    : null" />

                <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                    @csrf

                    <x-primary-button class="w-full justify-center gap-2">
                        <x-icon name="mail" class="h-4 w-4" />
                        {{ __('Resend Verification Email') }}
                    </x-primary-button>
                </form>

                <div class="relative" aria-hidden="true">
                    <div class="absolute inset-0 flex items-center">
                        <span class="app-shell-divider w-full"></span>
                    </div>
                    <div class="relative flex justify-center font-mono text-xs uppercase tracking-[0.2em] text-ink-muted">
                        <span class="bg-surface-card px-3">{{ __('Or') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf

                    <x-secondary-button type="submit" class="w-full justify-center gap-2">
                        <x-icon name="logout" class="h-4 w-4" />
                        {{ __('Log Out') }}
                    </x-secondary-button>
                </form>
            </div>

            <div class="auth-card-shell-footer text-center" data-auth-footer>
                <p class="form-note text-sm">
                    {{ __('New to redemption?') }}
                    <a href="{{ route('guide') }}" class="form-link font-medium">
                        {{ __('Read the redemption guide') }}
                    </a>
                </p>
            </div>
        </x-auth-card>
    </div>
</x-guest-layout>
