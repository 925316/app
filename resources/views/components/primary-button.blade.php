@props(['tag' => 'button'])

@php
    // Signal Console: solid brand fill, 36px control, brand focus ring.
    $buttonClasses = [
        'inline-flex h-9 items-center justify-center gap-2 rounded-sm border px-[0.875rem] text-sm font-medium whitespace-nowrap',
        'transition-colors duration-fast ease-out',
        'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 focus-visible:ring-offset-surface-page',
        'disabled:pointer-events-none disabled:opacity-50',
        'border-brand bg-brand text-on-brand hover:border-brand-hover hover:bg-brand-hover',
    ];
@endphp

@if ($tag === 'a')
    <a {{ $attributes->class($buttonClasses) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit'])->class($buttonClasses) }}>
        {{ $slot }}
    </button>
@endif
