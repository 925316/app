@php
use Illuminate\Contracts\Auth\MustVerifyEmail;

$initials = collect(explode(' ', $user->username ?? 'U'))
    ->take(2)
    ->map(fn($word) => strtoupper(substr($word, 0, 1)))
    ->join('');
@endphp

<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Profile') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Account details, security settings, and recovery actions') }}
    </x-slot>

    @php
        $updatedLocale = session('locale-updated-value');
        $updatedLocaleLabel = is_string($updatedLocale) ? ($supportedLocales[$updatedLocale] ?? strtoupper($updatedLocale)) : null;
    @endphp

    <div class="ops-page" data-page="profile-edit">
        <section class="ops-panel" aria-label="{{ __('Account overview') }}">
            <div class="flex min-w-0 items-center gap-4">
                <div class="user-avatar flex h-14 w-14 shrink-0 items-center justify-center">
                    <span class="text-base font-semibold">{{ $initials }}</span>
                </div>

                <div class="min-w-0 flex-1">
                    <h3 class="ops-panel__title truncate">{{ $user->username }}</h3>
                    <p class="ops-panel__meta truncate font-mono">{{ $user->email }}</p>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    @if ($user->hasVerifiedEmail())
                        <x-status-badge status="active" :text="__('Verified')" />
                    @else
                        <x-status-badge status="warning" :text="__('Unverified')" />
                    @endif
                    <span class="badge badge-default">{{ __('User ID') }} <span class="font-mono">#{{ $user->id }}</span></span>
                </div>
            </div>

            <div>
                <div class="ops-kv">
                    <span class="ops-kv__label">{{ __('Member since') }}</span>
                    <span class="ops-kv__value">{{ $user->created_at->format('M d, Y') }} · {{ $user->created_at->diffForHumans() }}</span>
                </div>
                <div class="ops-kv">
                    <span class="ops-kv__label">{{ __('Language') }}</span>
                    <span class="ops-kv__value">{{ __('Sidebar control only') }}</span>
                </div>
            </div>
            <p class="ops-panel__meta">
                {{ __('Use the language menu in the sidebar account area to change your locale. This page no longer repeats that control so profile settings stay focused.') }}
            </p>
        </section>

        <div class="ops-split">
            <div class="flex flex-col gap-4" aria-label="{{ __('Profile settings') }}">
                @if ($isAdmin)
                    <section class="ops-panel" aria-label="{{ __('Profile Information') }}">
                        <div class="ops-panel__head">
                            <h3 class="ops-panel__title">{{ __('Profile Information') }}</h3>
                            <p class="ops-panel__meta">{{ __('Update the account name and email address used across the application.') }}</p>
                        </div>

                        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="username" :value="__('Username')" />
                                <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $user->username)"
                                    required autofocus autocomplete="username" />
                                <x-input-error class="mt-2" :messages="$errors->get('username')" />
                            </div>

                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)"
                                    required autocomplete="email" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <x-primary-button>{{ __('Save') }}</x-primary-button>

                                @if (session('status') === 'profile-updated')
                                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                                        class="form-note text-sm">
                                        {{ __('Saved.') }}
                                        @if ($updatedLocaleLabel)
                                            {{ __('Current language:') }} {{ $updatedLocaleLabel }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </form>

                        @if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div class="form-divider space-y-2">
                                <p class="ops-panel__meta">{{ __('Your email address is unverified.') }}</p>

                                <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="form-link text-sm underline">
                                        {{ __('Resend verification email') }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    </section>
                @elseif ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <section class="ops-panel" aria-label="{{ __('Verification') }}">
                        <div class="ops-panel__head">
                            <h3 class="ops-panel__title">{{ __('Verify your email address') }}</h3>
                            <p class="ops-panel__meta">
                                {{ __('Your account details are managed by an administrator, but you can still resend the verification email from here.') }}
                            </p>
                        </div>

                        <p class="ops-panel__meta">{{ __('Your email address is unverified.') }}</p>

                        <form id="send-verification" method="post" action="{{ route('verification.send') }}" class="inline">
                            @csrf
                            <button type="submit" class="form-link text-sm underline">
                                {{ __('Resend verification email') }}
                            </button>
                        </form>
                    </section>
                @endif

                <section class="ops-panel" aria-label="{{ __('Update Password') }}">
                    <div class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Update Password') }}</h3>
                        <p class="ops-panel__meta">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
                    </div>

                    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                        @csrf
                        @method('put')

                        <div>
                            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
                            <x-text-input id="update_password_current_password" name="current_password" type="password"
                                class="mt-1 block w-full" autocomplete="current-password" />
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="update_password_password" :value="__('New Password')" />
                            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full"
                                autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
                            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                                class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>

                            @if (session('status') === 'password-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                                    class="form-note text-sm">{{ __('Saved.') }}</p>
                            @endif
                        </div>
                    </form>
                </section>
            </div>

            <div class="flex flex-col gap-4" aria-label="{{ __('Danger zone') }}">
                <section class="ops-panel" aria-label="{{ __('Delete Account') }}">
                    <div class="ops-panel__head">
                        <h3 class="ops-panel__title">{{ __('Delete Account') }}</h3>
                        <p class="ops-panel__meta">
                            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
                        </p>
                    </div>

                    <p class="ops-panel__meta">
                        {{ __('Before deleting your account, please download any data or records you want to keep.') }}
                    </p>

                    <div>
                        <x-danger-button x-data=""
                            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">{{ __('Delete Account') }}</x-danger-button>
                    </div>
                </section>
            </div>
        </div>

        <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-6 p-6">
                @csrf
                @method('delete')

                <div class="space-y-2">
                    <h2 class="card-modal-title text-lg font-medium">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>

                    <p class="card-modal-copy text-sm">
                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm.') }}
                    </p>
                </div>

                <div class="space-y-3">
                    <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                        placeholder="{{ __('Password') }}" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                </div>

                <div class="flex flex-wrap justify-end gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button>
                        {{ __('Delete Account') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    </div>
</x-app-sidebar-layout>
