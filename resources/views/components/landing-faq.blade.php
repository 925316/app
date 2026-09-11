@props(['question' => null, 'open' => false])

<details class="landing-panel-soft rounded-2xl px-4 py-3" @if ($open) open @endif>
    <summary class="landing-focus-ring cursor-pointer list-none text-sm font-medium leading-6 text-[rgb(var(--landing-ink))]">
        {{ $question }}
    </summary>
    <div class="mt-2 text-sm leading-6 text-[rgb(var(--landing-muted))]">
        {{ $slot }}
    </div>
</details>
