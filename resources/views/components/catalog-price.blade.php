{{-- Format angka menjadi harga Rupiah --}}
@props(['amount' => 0, 'size' => 'md'])

@php
    // Pilihan ukuran tulisan harga
    $sizes = [
        'sm' => 'text-sm font-bold',
        'md' => 'text-base sm:text-lg font-extrabold',
        'lg' => 'text-2xl sm:text-3xl font-extrabold',
    ];
    $class = $sizes[$size] ?? $sizes['md'];
@endphp

<span {{ $attributes->merge(['class' => "text-[#127A3E] {$class}"]) }}>
    Rp {{ number_format((float) $amount, 0, ',', '.') }}
</span>