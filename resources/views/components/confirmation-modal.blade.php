@props([
    'id' => 'checkout-confirmation-modal',
    'title' => 'Konfirmasi Checkout',
    'message' => 'Apakah Anda yakin ingin memproses checkout pesanan ini?',
    'confirmText' => 'Ya, Checkout',
    'cancelText' => 'Batal',
    'confirmId' => 'confirm-checkout-btn',
])

<x-modal :id="$id" :title="$title" {{ $attributes }}>
    <p id="{{ $id }}-message" class="text-sm text-[#527064]">{{ $message }}</p>

    <div id="{{ $id }}-details" class="mt-3 rounded-xl bg-[#F8FCF9] border border-[#CFE2D6] p-3 text-sm space-y-1.5"></div>

    <x-slot:footer>
        <button type="button" class="vm-btn vm-btn-secondary" data-modal-close="{{ $id }}">
            {{ $cancelText }}
        </button>
        <button type="button" id="{{ $confirmId }}" data-confirm class="vm-btn vm-btn-primary">
            {{ $confirmText }}
        </button>
    </x-slot:footer>
</x-modal>