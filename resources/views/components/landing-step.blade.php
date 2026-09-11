@props(['label' => null, 'description' => null, 'meta' => null, 'span' => null, 'showProgress' => false])

<div @class(['landing-panel-soft rounded-2xl p-4', $span])>
    @if ($label)
        <p class="text-xs uppercase tracking-[0.12em] text-[rgb(var(--landing-muted))]">{{ $label }}</p>
    @endif
    @if ($description)
        <p @class(['mt-2 text-sm leading-6', 'text-[rgb(var(--landing-ink))]' => $showProgress])>{{ $description }}</p>
    @endif
    @if ($showProgress)
        <div class="landing-progress-track mt-3 h-2 rounded-full">
            <div class="landing-rainbow-bar h-2 w-11/12 rounded-full"></div>
        </div>
        @if ($meta)
            <p class="mt-2 text-xs text-[rgb(var(--landing-muted))]">{{ $meta }}</p>
        @endif
    @endif
</div>
