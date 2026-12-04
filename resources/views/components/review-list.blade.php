@props([
    'containerId' => 'review-list-container',
    'emptyId' => 'review-list-empty',
])

<section {{ $attributes }}>
    <h3 class="text-base font-bold text-[#123D29] mb-3">Ulasan Transaksi</h3>
    <div id="{{ $containerId }}" class="space-y-3"></div>
    <x-empty-state
        :id="$emptyId"
        class="tx-hidden"
        title="Belum ada review"
        description="Review akan tampil setelah pembeli memberikan penilaian."
    />
</section>