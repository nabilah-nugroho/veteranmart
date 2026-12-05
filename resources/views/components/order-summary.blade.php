@props([
    'subtotalId' => 'order-summary-subtotal',
    'totalId' => 'order-summary-total',
    'countId' => 'order-summary-count',
    'ctaLabel' => 'Lanjut ke Checkout',
    'ctaHref' => null,
    'ctaId' => null,
    'ctaType' => 'button',
])

<aside class="vm-card p-4" {{ $attributes }}>
    <h2 class="text-base font-bold text-[#123D29] mb-3">Ringkasan Pesanan</h2>

    <div class="tx-summary-row text-sm text-[#527064]">
        <span>Total Item</span>
        <span id="{{ $countId }}" class="font-semibold text-[#123D29]">0</span>
    </div>

    <div class="tx-summary-row text-sm text-[#527064]">
        <span>Subtotal</span>
        <span id="{{ $subtotalId }}" class="vm-price">Rp0</span>
    </div>

    <div class="tx-summary-total text-base text-[#123D29]">
        <span>Total Pembayaran</span>
        <span id="{{ $totalId }}" class="vm-price">Rp0</span>
    </div>

    @if ($ctaHref)
        <a href="{{ $ctaHref }}" @if ($ctaId) id="{{ $ctaId }}" @endif class="vm-btn vm-btn-primary w-full">
            {{ $ctaLabel }}
        </a>
    @else
        <button
            type="{{ $ctaType }}"
            @if ($ctaId) id="{{ $ctaId }}" @endif
            class="vm-btn vm-btn-primary w-full"
        >
            {{ $ctaLabel }}
        </button>
    @endif
</aside>