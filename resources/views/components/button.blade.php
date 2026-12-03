@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
])

@php
    $variantClass = match ($variant) {
        'secondary' => 'vm-btn-secondary',
        'danger' => 'vm-btn-danger',
        'primary-pill' => 'vm-btn-primary rounded-full',
        default => 'vm-btn-primary',
    };

    $classes = "vm-btn {$variantClass}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
