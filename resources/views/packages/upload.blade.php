<x-app-sidebar-layout>
    <x-slot name="header">
        {{ __('Add Package') }}
    </x-slot>

    <x-slot name="subheader">
        {{ __('New release entry with version metadata, distribution link and security references') }}
    </x-slot>

    <x-slot name="actions">
        <a href="{{ route('packages.index') }}" class="btn btn-secondary btn-sm">{{ __('Back to Packages') }}</a>
    </x-slot>

    <div class="ops-page" data-page="packages-upload">
        <section class="ops-panel mx-auto w-full max-w-3xl" aria-label="{{ __('Add Package') }}">
            <form method="POST" action="{{ route('packages.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="version" class="form-label">{{ __('Version') }}</label>
                    <input type="text" name="version" id="version" value="{{ old('version') }}" class="form-input table-code"
                        placeholder="{{ __('e.g., 1.0.0 (semantic versioning)') }}">
                    @error('version')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                    <p class="form-note text-xs">
                        {{ __('Please use semantic versioning format (e.g., 1.0.0, 2.3.1-beta.1)') }}
                    </p>
                </div>

                <div>
                    <label for="release_channel" class="form-label">{{ __('Release Channel') }}</label>
                    <select name="release_channel" id="release_channel" class="form-select">
                        <option value="stable" {{ old('release_channel') === 'stable' ? 'selected' : '' }}>{{ __('Stable') }}</option>
                        <option value="dev" {{ old('release_channel') === 'dev' ? 'selected' : '' }}>{{ __('Development') }}</option>
                    </select>
                    @error('release_channel')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="download_url" class="form-label">{{ __('Download URL') }}</label>
                    <input type="url" name="download_url" id="download_url" value="{{ old('download_url') }}" class="form-input table-code"
                        placeholder="{{ __('https://example.com/downloads/package.zip') }}">
                    @error('download_url')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                    <p class="form-note text-xs">
                        {{ __('Enter the direct download URL for the package file.') }}
                    </p>
                </div>

                <div>
                    <label for="virus_detection_url" class="form-label">{{ __('Virus Detection Link (Optional)') }}</label>
                    <textarea name="virus_detection_url" id="virus_detection_url" rows="3" class="form-textarea table-code"
                        placeholder="{{ __('https://www.virustotal.com/gui/file/abc123') }}&#10;{{ __('https://www.hybrid-analysis.com/sample/def456') }}&#10;{{ __('https://www.joesandbox.com/analysis/789') }}">{{ old('virus_detection_url') }}</textarea>
                    @error('virus_detection_url')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                    <p class="form-note text-xs">
                        {{ __('Optional: Add virus scanning or hash verification links (one per line). These will be displayed as clickable links for users to verify package safety.') }}
                    </p>
                </div>

                <div>
                    <label for="changelog" class="form-label">{{ __('Changelog') }}</label>
                    <textarea name="changelog" id="changelog" rows="6" class="form-textarea"
                        placeholder="{{ __('Describe the changes in this version...') }}">{{ old('changelog') }}</textarea>
                    @error('changelog')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-divider flex justify-end gap-3">
                    <a href="{{ route('packages.index') }}" class="btn btn-secondary btn-sm">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('Add Package') }}</button>
                </div>
            </form>
        </section>
    </div>
</x-app-sidebar-layout>
