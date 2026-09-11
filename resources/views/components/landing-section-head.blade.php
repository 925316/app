@props(['kicker' => null, 'title' => null, 'titleId' => null, 'description' => null])

<div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="max-w-2xl">
        @if ($kicker)
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[rgb(var(--landing-glow))]">{{ $kicker }}</p>
        @endif
        <h2 @if ($titleId) id="{{ $titleId }}" @endif class="landing-display mt-3 text-4xl font-semibold leading-tight sm:text-5xl">{{ $title }}</h2>
    </div>
    @if ($description)
        <p class="max-w-xl text-sm leading-7 text-[rgb(var(--landing-muted))] sm:text-right">{{ $description }}</p>
    @endif
</div>
