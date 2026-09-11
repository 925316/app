@props(['title' => null, 'description' => null])

<div class="landing-panel-soft rounded-2xl p-4">
    @if ($title)
        <dt class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ $title }}</dt>
    @endif
    @if ($description)
        <dd class="mt-2 text-sm leading-6 text-[rgb(var(--landing-ink))]">{{ $description }}</dd>
    @endif
</div>
