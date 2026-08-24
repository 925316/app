<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Edit Account') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Update identity and credentials; access history is preserved') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('accounts.show', $account) }}" class="btn btn-secondary btn-sm">{{ __('Back to Account') }}</a>
    </x-slot>

    <div class="ops-page" data-page="accounts-edit">
        <section class="ops-panel mx-auto w-full max-w-3xl" aria-label="{{ __('Edit Account') }}">
            <form method="POST" action="{{ route('accounts.update', $account) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <label for="username" class="form-label">{{ __('Username') }}</label>
                        <input type="text" name="username" id="username" value="{{ old('username', $account->username) }}" required class="form-input font-mono">
                        @error('username')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="form-label">{{ __('Email Address') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $account->email) }}" required class="form-input">
                        @error('email')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">{{ __('New Password (Optional)') }}</label>
                        <input type="password" name="password" id="password" class="form-input">
                        <p class="form-note text-xs">{{ __('Leave blank to keep current password. Password must contain at least one lowercase letter, one uppercase letter, and one number.') }}</p>
                        @error('password')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">{{ __('Confirm New Password') }}</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-input">
                    </div>
                </div>

                <div class="form-divider flex justify-end gap-3">
                    <a href="{{ route('accounts.show', $account) }}" class="btn btn-secondary btn-sm">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('Update Account') }}</button>
                </div>
            </form>
        </section>
    </div>
</x-app-sidebar-layout>
