<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Create License') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('Generate or register a key, assign privilege, set lifecycle defaults') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('licenses.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to List') }}</a>
    </x-slot>

    <div class="ops-page" data-page="licenses-create">
        <section class="ops-panel mx-auto w-full max-w-3xl" aria-label="{{ __('Create License') }}">
            <form method="POST" action="{{ route('licenses.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="key" class="form-label mb-1">{{ __('License Key') }}</label>
                    <input type="text" name="key" id="key" value="{{ old('key') }}" class="form-input font-mono"
                        placeholder="{{ __('Leave blank to auto-generate (Format: XXXXX-XXXXX-XXXXX-XXXXX-XXXXX)') }}">
                    @error('key')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="used_by" class="form-label mb-1">{{ __('Assign to Account') }}</label>
                    <select name="used_by" id="used_by" class="form-select">
                        <option value="">{{ __('Unassigned') }}</option>
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" {{ old('used_by') == $account->id ? 'selected' : '' }}>
                                {{ $account->username }} ({{ $account->email }})
                            </option>
                        @endforeach
                    </select>
                    @error('used_by')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="privilege" class="form-label mb-1">{{ __('Privilege Level') }}</label>
                    <select name="privilege" id="privilege" class="form-select">
                        @foreach ($privilegeOptions as $value => $label)
                            <option value="{{ $value }}" {{ old('privilege', 0) == $value ? 'selected' : '' }}>
                                {{ ucfirst($label) }}
                            </option>
                        @endforeach
                    </select>
                    @error('privilege')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="form-label mb-1">{{ __('Initial Status') }}</label>
                    <select name="status" id="status" class="form-select">
                        @foreach ($statusOptions as $value => $label)
                            <option value="{{ $value }}" {{ old('status', 0) == $value ? 'selected' : '' }}>
                                {{ ucfirst($label) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="expires_at" class="form-label mb-1">{{ __('Expiration Date') }}</label>
                    <input type="date" name="expires_at" id="expires_at" value="{{ old('expires_at', now()->addYear()->format('Y-m-d')) }}" class="form-input font-mono">
                    @error('expires_at')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="notes" class="form-label mb-1">{{ __('Notes') }}</label>
                    <textarea name="notes" id="notes" rows="3" class="form-textarea">{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="form-error mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-divider flex justify-end gap-3">
                    <a href="{{ route('licenses.index') }}" class="btn btn-secondary btn-sm">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('Create License') }}</button>
                </div>
            </form>
        </section>
    </div>
</x-app-sidebar-layout>
