@props(['label', 'id' => null, 'value' => '0', 'hint' => null, 'danger' => false])

<div class="bg-white rounded-xl border border-gray-200/90 p-5">
    <p class="text-xs font-medium text-gray-500">{{ $label }}</p>
    <div @if($id) id="{{ $id }}" @endif
         class="mt-2.5 text-3xl font-extrabold tabular-nums {{ $danger ? 'text-red-500' : 'text-gray-900' }}">
        {{ $value }}
    </div>
    @if ($hint)
        <p class="mt-2 text-[11px] text-gray-400">{{ $hint }}</p>
    @endif
</div>