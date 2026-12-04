@props([
    'id',
    'title' => '',
])

<div
    id="{{ $id }}"
    class="tx-modal-backdrop tx-hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes }}
>
    <div class="tx-modal-dialog" data-modal-dialog>
        <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#CFE2D6]">
            <h3 id="{{ $id }}-title" class="text-base font-bold text-[#123D29]">{{ $title }}</h3>
            <button
                type="button"
                class="vm-btn vm-btn-secondary !px-2.5 !py-1.5 text-xs"
                data-modal-close="{{ $id }}"
                aria-label="Tutup modal"
            >
                Tutup
            </button>
        </div>

        <div class="mt-3">
            {{ $slot }}
        </div>

        @isset($footer)
            <div class="tx-modal-actions">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>