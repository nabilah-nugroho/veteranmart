@props([
    'title' => 'Belum ada data',
    'description' => null,
    'id' => null,
])

<div
    @if ($id) id="{{ $id }}" @endif
    {{ $attributes->merge(['class' => 'vm-empty-state']) }}
>
    <p class="font-semibold text-[#123D29]">{{ $title }}</p>
    @if ($description)
        <p class="mt-1">{{ $description }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-4">
            {{ $slot }}
        </div>
    @endif
</div>