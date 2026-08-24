@props([
    'paginator' => null,
    'showTotal' => true,
    'label' => __('Showing :a to :b of :c results'),
    'size' => 'regular',
])

@php
    $showTotal = filter_var($showTotal, FILTER_VALIDATE_BOOLEAN);

    if (!$paginator) {
        return;
    }

    $total = $paginator->total();
    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
    $perPage = $paginator->perPage();

    $from = ($currentPage - 1) * $perPage + 1;
    $to = min($currentPage * $perPage, $total);

    // Signal Console: compact hairline boxes with mono numerals.
    $sizeClasses = [
        'tiny' => 'h-6 px-1.5 text-[11px]',
        'small' => 'h-7 px-2 text-xs',
        'regular' => 'h-8 px-2.5 text-xs',
        'big' => 'h-9 px-3 text-sm',
    ];

    $btnSize = $sizeClasses[$size] ?? $sizeClasses['regular'];

    $pageLinkBase = 'inline-flex items-center justify-center rounded-sm border font-mono tabular-nums'
        .' transition-colors duration-fast ease-out'
        .' focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 focus-visible:ring-offset-surface-page';

    $pageLinkIdle = $btnSize
        .' border-line bg-transparent text-ink-secondary hover:border-line-strong hover:bg-surface-muted hover:text-ink';

    $pageLinkActive = $btnSize
        .' border-brand bg-brand font-semibold text-on-brand';

    $pageLinkDisabled = 'inline-flex cursor-not-allowed items-center justify-center rounded-sm border border-line text-ink-muted opacity-60 '
        .$btnSize;
@endphp

@if($paginator->hasPages())
<nav class="table-pagination flex flex-col justify-between gap-3 text-sm sm:flex-row sm:items-center"
     role="navigation"
     aria-label="{{ __('Pagination Navigation') }}">

    {{-- Total Records Info --}}
    @if($showTotal && $total > 0)
    <div class="text-xs text-ink-muted">
        {!! str_replace(':c', '<span class="font-mono tabular-nums text-ink">'.$total.'</span>',
            str_replace(':b', '<span class="font-mono tabular-nums text-ink">'.$to.'</span>',
            str_replace(':a', '<span class="font-mono tabular-nums text-ink">'.$from.'</span>', $label))) !!}
    </div>
    @endif

    {{-- Pagination Controls --}}
    <div class="flex items-center gap-1.5">
        {{-- Previous Page --}}
        @if($paginator->onFirstPage())
        <span class="{{ $pageLinkDisabled }}">
            <x-icon name="arrow-left" class="w-4 h-4" />
        </span>
        @else
        <a href="{{ $paginator->previousPageUrl() }}"
           rel="prev"
           class="{{ $pageLinkBase }} {{ $pageLinkIdle }}">
            <x-icon name="arrow-left" class="w-4 h-4" />
        </a>
        @endif

        {{-- Page Numbers --}}
        <div class="hidden items-center gap-1.5 sm:flex">
            @php
                $start = max(1, $currentPage - 2);
                $end = min($lastPage, $currentPage + 2);

                if ($end - $start < 4) {
                    if ($start == 1) {
                        $end = min($lastPage, $start + 4);
                    } elseif ($end == $lastPage) {
                        $start = max(1, $end - 4);
                    }
                }
            @endphp

            {{-- First Page --}}
            @if($start > 1)
            <a href="{{ $paginator->url(1) }}"
               class="{{ $pageLinkBase }} {{ $pageLinkIdle }}">
                1
            </a>
            @if($start > 2)
            <span class="px-2 font-mono text-xs text-ink-muted">...</span>
            @endif
            @endif

            {{-- Page Links --}}
            @for($page = $start; $page <= $end; $page++)
                @if($page == $currentPage)
                <span class="{{ $pageLinkBase }} {{ $pageLinkActive }}" aria-current="page">
                    {{ $page }}
                </span>
                @else
                <a href="{{ $paginator->url($page) }}"
                   class="{{ $pageLinkBase }} {{ $pageLinkIdle }}">
                    {{ $page }}
                </a>
                @endif
            @endfor

            {{-- Last Page --}}
            @if($end < $lastPage)
            @if($end < $lastPage - 1)
            <span class="px-2 font-mono text-xs text-ink-muted">...</span>
            @endif
            <a href="{{ $paginator->url($lastPage) }}"
               class="{{ $pageLinkBase }} {{ $pageLinkIdle }}">
                {{ $lastPage }}
            </a>
            @endif
        </div>

        {{-- Current Page Info (Mobile) --}}
        <span class="px-3 text-xs text-ink-muted sm:hidden">
            <span class="font-mono tabular-nums text-ink">{{ $currentPage }}</span>
            <span>/ {{ $lastPage }}</span>
        </span>

        {{-- Next Page --}}
        @if($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           rel="next"
           class="{{ $pageLinkBase }} {{ $pageLinkIdle }}">
            <x-icon name="arrow-right" class="w-4 h-4" />
        </a>
        @else
        <span class="{{ $pageLinkDisabled }}">
            <x-icon name="arrow-right" class="w-4 h-4" />
        </span>
        @endif
    </div>
</nav>
@endif
