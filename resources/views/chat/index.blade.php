@extends('layouts.dashboard', ['title' => 'Chat · VeteranMart'])

@section('content')
<main
    id="chat-app"
    data-chat-app
    data-current-user-id="{{ auth()->id() }}"
    class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8"
>
    <header class="mb-4 flex items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#127A3E]">Pesan</p>
            <h1 class="mt-1 text-2xl font-extrabold text-[#173D29]">Chat</h1>
            <p class="mt-1 text-sm text-[#527064]">Diskusikan produk langsung dengan buyer atau seller.</p>
        </div>
        <span class="hidden rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-[#527064] sm:inline-flex">
            Balasan diperbarui otomatis
        </span>
    </header>

    <p data-chat-error class="mb-3 hidden rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert"></p>

    <div class="chat-shell overflow-hidden rounded-2xl border border-[#D4E8DB] bg-white shadow-sm">
        <aside data-conversation-panel class="chat-sidebar flex min-h-0 flex-col border-r border-[#D4E8DB]">
            <div class="border-b border-[#E7F0EA] px-4 py-4 sm:px-5">
                <h2 class="font-bold text-[#173D29]">Percakapan</h2>
                <p class="mt-1 text-xs text-[#6B8B7B]">Chat produk dan transaksi kamu</p>
            </div>
            <div data-conversation-loading class="px-4 py-6 text-sm text-[#6B8B7B]">Memuat percakapan…</div>
            <div data-conversation-empty class="vm-empty-state mx-4 my-4 hidden">Belum ada percakapan. Mulai chat dari halaman detail produk.</div>
            <div data-conversation-list class="min-h-0 flex-1 overflow-y-auto" aria-label="Daftar percakapan"></div>
        </aside>

        <section data-chat-panel class="chat-panel flex min-h-0 flex-col">
            <div data-chat-placeholder class="m-auto px-6 py-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EFFAF3] text-[#127A3E]" aria-hidden="true">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h7m-9 8 2.3-3.1A8 8 0 1 1 20 14" />
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-bold text-[#173D29]">Pilih percakapan</h2>
                <p class="mt-1 text-sm text-[#6B8B7B]">Pesan akan muncul di sini.</p>
            </div>

            <div data-chat-content class="hidden min-h-0 flex-1 flex-col">
                <header class="flex items-center gap-3 border-b border-[#E7F0EA] px-3 py-3 sm:px-5">
                    <button data-chat-back type="button" class="vm-btn vm-btn-secondary chat-back-button min-h-11 min-w-11 px-2 md:hidden" aria-label="Kembali ke percakapan">
                        <span aria-hidden="true">←</span>
                    </button>
                    <div class="min-w-0 flex-1">
                        <h2 data-chat-name class="truncate font-bold text-[#173D29]">Percakapan</h2>
                        <p data-chat-role class="text-xs capitalize text-[#6B8B7B]"></p>
                    </div>
                </header>

                <x-chat.product-context-card />

                <div data-message-loading class="hidden px-5 py-4 text-sm text-[#6B8B7B]">Memuat pesan…</div>
                <div data-message-empty class="hidden px-5 py-4 text-center text-sm text-[#6B8B7B]">Kirim pesan pertama untuk memulai percakapan.</div>
                <div data-message-list class="chat-messages min-h-0 flex-1 overflow-y-auto px-3 py-4 sm:px-5" aria-live="polite" aria-label="Pesan"></div>

                <x-chat.input />
            </div>
        </section>
    </div>

    <template data-conversation-item-template>
        <x-chat.conversation-item />
    </template>
    <template data-message-template>
        <x-chat.message-bubble />
    </template>
</main>
@endsection

@push('scripts')
    @vite(['resources/css/features/chat.css', 'resources/js/features/chat.js'])
@endpush
