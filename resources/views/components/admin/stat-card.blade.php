@props(['label', 'id' => null, 'value' => '0', 'hint' => null, 'accent' => 'green'])

@php
    $badgeClass = match ($accent) {
        'amber' => 'bg-amber-50 text-amber-700 border-amber-200',
        'red' => 'bg-red-50 text-red-700 border-red-200',
        'blue' => 'bg-blue-50 text-blue-700 border-blue-200',
        default => 'bg-emerald-50 text-[#127A3E] border-emerald-200',
    };
@endphp

<div class="bg-white rounded-2xl border border-gray-200/80 p-5 shadow-xs">
    <div class="flex items-center justify-between gap-2">
        <span class="text-xs font-semibold text-gray-500">{{ $label }}</span>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold border {{ $badgeClass }}">
            Live
        </span>
    </div>
    <div @if($id) id="{{ $id }}" @endif class="mt-3 text-3xl font-extrabold text-gray-900 tabular-nums">
        {{ $value }}
    </div>
    @if ($hint)
        <p class="mt-1.5 text-xs text-gray-500">{{ $hint }}</p>
    @endif
</div>  