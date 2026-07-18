@props([
    'label' => null,
    'value' => null,
    'hint' => null,
])

<div {{ $attributes->class(['ops-metric']) }}>
    <span class="ops-metric__value">{{ $value }}</span>
    <span class="ops-metric__label">{{ $label }}</span>
    @if ($hint)
        <span class="ops-metric__hint">{{ $hint }}</span>
    @endif
</div>
