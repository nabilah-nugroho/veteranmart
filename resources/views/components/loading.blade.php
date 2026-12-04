@props([
    'text' => 'Memuat data...',
    'id' => null,
])

<div
    @if ($id) id="{{ $id }}" @endif
    {{ $attributes->merge(['class' => 'tx-state tx-state--loading']) }}
>
    <span>{{ $text }}</span>
</div>