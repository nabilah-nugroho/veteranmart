@props([
    'type' => 'success',
    'message' => null,
    'id' => null,
])

@php
    $variantClass = match ($type) {
        'error', 'danger' => 'vm-alert-error',
        default => 'vm-alert-success',
    };
@endphp

<div
    @if ($id) id="{{ $id }}" @endif
    role="alert"
    {{ $attributes->merge(['class' => "vm-alert {$variantClass}"]) }}
>
    @if ($message)
        <span>{{ $message }}</span>
    @else
        {{ $slot }}
    @endif
</div>