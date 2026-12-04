@props([
    'user',
])

@php
    $isAdmin = ($user->role ?? 'user') === 'admin';
    $myProductsUrl = \Illuminate\Support\Facades\Route::has('products.mine')
        ? route('products.mine')
        : (\Illuminate\Support\Facades\Route::has('seller.products.index')
            ? route('seller.products.index')
            : (\Illuminate\Support\Facades\Route::has('products.index')
                ? route('products.index')
                : url('/produk')));
@endphp

<section class="rounded-2xl border border-[#DEE2E6] bg-white p-5 sm:p-6 shadow-xs">
    <div class="flex items-start justify-between gap-4">
        <div class="flex items-center gap-3.5 min-w-0">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#EAF7EF] text-base font-bold text-[#198754]">
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <h2 class="truncate text-lg font-bold text-[#212529]">Profil Kamu</h2>
                <p class="truncate text-sm text-[#6C757D]">{{ $user->email }}</p>
            </div>
        </div>

        <span class="shrink-0 rounded-full bg-[#EAF7EF] px-2.5 py-1 text-xs font-semibold text-[#146C43]">
            {{ $isAdmin ? 'Admin' : 'Aktif' }}
        </span>
    </div>

    <dl class="mt-5 grid grid-cols-1 gap-3 border-t border-[#DEE2E6] pt-4 text-sm sm:grid-cols-2">
        <div>
            <dt class="text-xs font-medium text-[#6C757D]">Nama Lengkap</dt>
            <dd class="mt-0.5 font-semibold text-[#212529] truncate">{{ $user->name }}</dd>
        </div>

        <div>
            <dt class="text-xs font-medium text-[#6C757D]">NIM</dt>
            <dd class="mt-0.5 font-semibold text-[#212529]">{{ $user->nim ?: '-' }}</dd>
        </div>

        <div>
            <dt class="text-xs font-medium text-[#6C757D]">Fakultas</dt>
            <dd class="mt-0.5 font-semibold text-[#212529]">{{ $user->faculty ?: 'Belum diisi' }}</dd>
        </div>

        <div>
            <dt class="text-xs font-medium text-[#6C757D]">Program Studi</dt>
            <dd class="mt-0.5 font-semibold text-[#212529]">{{ $user->study_program ?: 'Belum diisi' }}</dd>
        </div>
    </dl>

    <div class="mt-5 flex flex-wrap items-center gap-2.5 border-t border-[#DEE2E6] pt-4">
        <a
            href="{{ route('profile.show') }}"
            class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-[#198754] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#146C43]"
        >
            Kelola Profil
        </a>

        @if(! $isAdmin)
            <a
                href="{{ $myProductsUrl }}"
                class="inline-flex min-h-[42px] items-center justify-center rounded-xl border border-[#DEE2E6] bg-white px-4 py-2 text-sm font-semibold text-[#212529] transition hover:bg-[#F8FAF9]"
            >
                Lihat produk saya
            </a>
        @endif
    </div>
</section>