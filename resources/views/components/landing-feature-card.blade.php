@props(['kicker' => null, 'title' => null, 'description' => null, 'meta' => null])

<article class="landing-panel rounded-3xl p-5">
    @if ($kicker)
        <p class="text-xs uppercase tracking-[0.14em] text-[rgb(var(--landing-muted))]">{{ $kicker }}</p>
    @endif
    @if ($title)
        <p class="landing-display mt-2 text-3xl font-semibold">{{ $title }}</p>
    @endif
    @if ($description)
        <p class="mt-2 text-sm leading-6 text-[rgb(var(--landing-muted))]">{{ $description }}</p>
    @endif
    @if ($meta)
        <p class="mt-4 text-xs uppercase tracking-[0.14em] text-[rgb(var(--landing-glow))]">{{ $meta }}</p>
    @endif
</article>
