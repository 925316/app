@props([
    'label' => null,
    'value' => null,
    'hint' => null,
])

<div {{ $attributes->class(['ops-metric']) }}>
    <span class="ops-metric__value font-mono tabular-nums">{{ $value }}</span>
    <span class="ops-metric__label text-[11px] uppercase tracking-[0.08em]">{{ $label }}</span>
    @if ($hint)
        <span class="ops-metric__hint">{{ $hint }}</span>
    @endif
</div>
