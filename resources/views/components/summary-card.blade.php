@props([
    'label',
    'value' => 0,
    'statKey' => '',
])

<div class="rounded-2xl border border-[#DEE2E6] bg-white p-5 sm:p-6 shadow-xs transition hover:border-[#198754]/40">
    <p
        class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#198754]"
        @if($statKey) data-stat="{{ $statKey }}" @endif
    >
        {{ number_format((int) $value, 0, ',', '.') }}
    </p>
    <p class="mt-1.5 text-sm font-medium text-[#6C757D]">
        {{ $label }}
    </p>
</div>