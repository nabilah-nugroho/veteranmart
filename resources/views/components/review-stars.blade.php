@props([
    'rating' => 0,
    'max' => 5,
])

@php
    $safeRating = max(0, min((int) $max, (int) $rating));
@endphp

<span
    class="inline-flex items-center gap-0.5 text-sm font-bold text-[#127A3E]"
    aria-label="Rating {{ $safeRating }} dari {{ $max }}"
    {{ $attributes }}
>
    @for ($i = 1; $i <= $max; $i++)
        <span>{{ $i <= $safeRating ? '★' : '☆' }}</span>
    @endfor
    <span class="ml-1 text-xs font-semibold text-[#527064]">({{ $safeRating }}/{{ $max }})</span>
</span>