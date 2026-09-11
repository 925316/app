@props(['current' => null])

@php
    $links = [
        ['key' => 'home', 'label' => __('Home'), 'href' => url('/')],
        ['key' => 'guide', 'label' => __('Redemption guide'), 'href' => route('guide')],
        ['key' => 'help', 'label' => __('Help'), 'href' => route('help')],
    ];
@endphp

<nav class="flex flex-wrap items-center justify-center gap-2 text-sm" aria-label="{{ __('Visitor navigation') }}" data-visitor-nav>
    @foreach ($links as $link)
        <a href="{{ $link['href'] }}"
            @class([
                'rounded-full border px-3 py-1.5 transition-colors duration-fast ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 focus-visible:ring-offset-surface-page',
                'border-line bg-brand-soft font-medium text-ink' => $current === $link['key'],
                'border-transparent text-ink-secondary hover:border-line hover:bg-surface-muted hover:text-ink' => $current !== $link['key'],
            ])
            @if ($current === $link['key']) aria-current="page" @endif>{{ $link['label'] }}</a>
    @endforeach
</nav>
