@props(['current' => 'home'])

@php
    $links = [
        ['key' => 'home', 'label' => __('Home'), 'href' => url('/')],
        ['key' => 'guide', 'label' => __('Redemption guide'), 'href' => route('guide')],
        ['key' => 'help', 'label' => __('Help'), 'href' => route('help')],
    ];
@endphp

<nav class="inline-flex flex-wrap items-center gap-2 text-sm" aria-label="{{ __('Visitor navigation') }}">
    @foreach ($links as $link)
        <a href="{{ $link['href'] }}"
            @class([
                'landing-focus-ring rounded-full px-3 py-1.5 transition duration-300',
                'landing-pill-accent' => $current === $link['key'],
                'text-[rgb(var(--landing-muted))] hover:text-[rgb(var(--landing-ink))]' => $current !== $link['key'],
            ])
            @if ($current === $link['key']) aria-current="page" @endif>{{ $link['label'] }}</a>
    @endforeach
</nav>
