@props([
    'action' => null,
    'method' => 'GET',
    'cleanForm' => true,
    'defaultValues' => null,
    'totalCount' => null,
    'showTotal' => false,
    'title' => 'Filter',
])

<section {{ $attributes->class(['filter-box-shell atelier-filter-console']) }} aria-label="{{ $title }}" data-filter-box data-atelier-filter-console>
    <form method="{{ $method }}" action="{{ $action }}"
        class="filter-box-form"
        role="search" aria-label="{{ $title }}"
        @if ($cleanForm) data-clean-form="true" @endif
        @if ($defaultValues) data-default-values="{{ $defaultValues }}" @endif>
        @if (filter_var($showTotal, FILTER_VALIDATE_BOOLEAN) && $totalCount !== null)
            <div class="filter-box-summary" aria-live="polite">
                <span class="filter-box-total-label">{{ __('Showing') }}</span>
                <span class="filter-box-total">{{ $totalCount }}</span>
            </div>
        @endif

        <div class="filter-box-body atelier-filter-console__body">
            {{ $slot }}
        </div>
    </form>
</section>
