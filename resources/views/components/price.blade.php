@props([
    'amount' => 0,
    'class' => '',
])

<span class="vm-price {{ $class }}">
    Rp{{ number_format((int) $amount, 0, ',', '.') }}
</span>