@props(['label' => null, 'title' => null, 'description' => null, 'meta' => null])

<article class="landing-panel-soft rounded-[1.8rem] p-5 sm:p-6">
    @if ($label)
        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[rgb(var(--landing-glow))]">{{ $label }}</p>
    @endif
    @if ($title)
        <h3 class="landing-display mt-3 text-3xl font-semibold leading-tight">{{ $title }}</h3>
    @endif
    @if ($description)
        <p class="mt-3 text-sm leading-7 text-[rgb(var(--landing-ink))] sm:text-base">{{ $description }}</p>
    @endif
    @if ($meta)
        <p class="mt-4 text-xs uppercase tracking-[0.14em] text-[rgb(var(--landing-muted))]">{{ $meta }}</p>
    @endif
</article>
