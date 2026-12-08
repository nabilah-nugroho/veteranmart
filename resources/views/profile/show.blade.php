@extends('layouts.dashboard')

@section('content')
<div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-8">
    {{-- Breadcrumb / Navigasi Atas --}}
    <div class="mb-5 flex items-center justify-between">
        <a
            href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#6C757D] transition hover:text-[#198754]"
        >
            <span>&larr;</span>
            <span>Kembali ke Dashboard</span>
        </a>

        <a
            href="{{ route('profile.edit') }}"
            class="inline-flex min-h-[42px] items-center justify-center rounded-xl bg-[#198754] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#146C43]"
        >
            Edit Profil
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-xl border border-[#198754]/30 bg-[#EAF7EF] px-4 py-3 text-sm font-medium text-[#146C43]">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-[#DEE2E6] bg-white shadow-xs">
        {{-- Header Profil --}}
        <div class="border-b border-[#DEE2E6] bg-gradient-to-r from-[#198754] to-[#146C43] px-6 py-7 text-white">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-2xl font-extrabold text-white ring-2 ring-white/30">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 [overflow-wrap:anywhere]">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-xl font-extrabold sm:text-2xl">{{ $user->name }}</h1>
                            <span class="rounded-full bg-white/20 px-2.5 py-0.5 text-xs font-semibold text-white">
                                Terverifikasi UPNVJ
                            </span>
                        </div>
                        <p class="mt-1 text-sm text-white/90">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail Informasi Akun & Akademik --}}
        <div class="p-6 sm:p-8">
            <h2 class="text-base font-bold text-[#212529]">Informasi Akun & Akademik</h2>
            <p class="mt-0.5 text-xs text-[#6C757D]">
                Email kampus dan NIM dikunci otomatis sesuai verifikasi akun UPNVJ.
            </p>

            <dl class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="rounded-xl border border-[#DEE2E6] bg-[#F8FAF9] p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#6C757D]">Nama Lengkap</dt>
                    <dd class="mt-1 text-sm font-bold text-[#212529]">{{ $user->name }}</dd>
                </div>

                <div class="rounded-xl border border-[#DEE2E6] bg-[#F8FAF9] p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#6C757D]">Nomor Induk Mahasiswa (NIM)</dt>
                    <dd class="mt-1 text-sm font-bold text-[#212529]">{{ $user->nim ?: '-' }}</dd>
                </div>

                <div class="rounded-xl border border-[#DEE2E6] bg-[#F8FAF9] p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#6C757D]">Email Kampus</dt>
                    <dd class="mt-1 text-sm font-bold text-[#212529] break-all">{{ $user->email }}</dd>
                </div>

                <div class="rounded-xl border border-[#DEE2E6] bg-[#F8FAF9] p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#6C757D]">Nomor Telepon / WhatsApp</dt>
                    <dd class="mt-1 text-sm font-bold text-[#212529]">{{ $user->phone ?: 'Belum diisi' }}</dd>
                </div>

                <div class="rounded-xl border border-[#DEE2E6] bg-[#F8FAF9] p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#6C757D]">Fakultas</dt>
                    <dd class="mt-1 text-sm font-bold text-[#212529]">{{ $user->faculty ?: 'Belum diisi' }}</dd>
                </div>

                <div class="rounded-xl border border-[#DEE2E6] bg-[#F8FAF9] p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-[#6C757D]">Program Studi</dt>
                    <dd class="mt-1 text-sm font-bold text-[#212529]">{{ $user->study_program ?: 'Belum diisi' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
