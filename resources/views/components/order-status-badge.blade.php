@props([
    'status' => 'pending',
])

@php
    $label = match ($status) {
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
        'rejected' => 'Ditolak',
        default => 'Menunggu',
    };
@endphp

<span data-order-status="{{ $status }}" {{ $attributes->merge(['class' => 'tx-status-badge']) }}>
    {{ $label }}
</span>