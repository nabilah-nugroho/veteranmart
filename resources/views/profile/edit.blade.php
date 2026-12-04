@extends('layouts.dashboard')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 sm:py-8">
    <div class="mb-5">
        <a
            href="{{ route('profile.show') }}"
            class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#6C757D] transition hover:text-[#198754]"
        >
            <span>&larr;</span>
            <span>Kembali ke Profil</span>
        </a>
    </div>

    <div class="rounded-2xl border border-[#DEE2E6] bg-white p-6 sm:p-8 shadow-xs">
        <div class="border-b border-[#DEE2E6] pb-5">
            <h1 class="text-xl font-extrabold text-[#212529] sm:text-2xl">Edit Profil</h1>
            <p class="mt-1 text-sm text-[#6C757D]">
                Perbarui nama tampilan, kontak WhatsApp, serta informasi fakultas dan program studi kamu.
            </p>
        </div>

        {{-- Alert Status AJAX / Server --}}
        <div
            id="profile-alert"
            role="alert"
            class="mt-5 hidden rounded-xl border px-4 py-3 text-sm font-medium"
        ></div>

        @if(session('success'))
            <div class="mt-5 rounded-xl border border-[#198754]/30 bg-[#EAF7EF] px-4 py-3 text-sm font-medium text-[#146C43]">
                {{ session('success') }}
            </div>
        @endif

        <form
            id="profile-edit-form"
            action="{{ route('profile.update') }}"
            method="POST"
            data-api-url="{{ url('/api/me') }}"
            data-redirect-url="{{ route('profile.show') }}"
            class="mt-6 space-y-5"
        >
            @csrf
            @method('PATCH')

            {{-- Field Terkunci (Read-only): Email & NIM --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="email_readonly" class="block text-sm font-semibold text-[#212529]">
                        Email Kampus <span class="text-xs font-normal text-[#6C757D]">(Tidak dapat diubah)</span>
                    </label>
                    <input
                        id="email_readonly"
                        type="email"
                        value="{{ $user->email }}"
                        disabled
                        readonly
                        class="mt-1.5 block w-full cursor-not-allowed rounded-xl border border-[#DEE2E6] bg-[#F1F3F5] px-3.5 py-2.5 text-sm text-[#6C757D]"
                    />
                </div>

                <div>
                    <label for="nim_readonly" class="block text-sm font-semibold text-[#212529]">
                        NIM <span class="text-xs font-normal text-[#6C757D]">(Tidak dapat diubah)</span>
                    </label>
                    <input
                        id="nim_readonly"
                        type="text"
                        value="{{ $user->nim ?? '-' }}"
                        disabled
                        readonly
                        class="mt-1.5 block w-full cursor-not-allowed rounded-xl border border-[#DEE2E6] bg-[#F1F3F5] px-3.5 py-2.5 text-sm text-[#6C757D]"
                    />
                </div>
            </div>

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-[#212529]">
                    Nama Lengkap <span class="text-red-600">*</span>
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    minlength="3"
                    maxlength="100"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Masukkan nama lengkap"
                    class="mt-1.5 block w-full rounded-xl border border-[#DEE2E6] bg-white px-3.5 py-2.5 text-sm text-[#212529] transition focus:border-[#198754] focus:outline-none focus:ring-2 focus:ring-[#198754]/20"
                />
                <p data-error-for="name" class="mt-1 text-xs font-medium text-red-600 {{ $errors->has('name') ? '' : 'hidden' }}">
                    {{ $errors->first('name') }}
                </p>
            </div>

            {{-- Nomor Telepon / WhatsApp --}}
            <div>
                <label for="phone" class="block text-sm font-semibold text-[#212529]">
                    Nomor Telepon / WhatsApp
                </label>
                <input
                    id="phone"
                    name="phone"
                    type="tel"
                    maxlength="20"
                    value="{{ old('phone', $user->phone) }}"
                    placeholder="Contoh: 081234567890"
                    class="mt-1.5 block w-full rounded-xl border border-[#DEE2E6] bg-white px-3.5 py-2.5 text-sm text-[#212529] transition focus:border-[#198754] focus:outline-none focus:ring-2 focus:ring-[#198754]/20"
                />
                <p data-error-for="phone" class="mt-1 text-xs font-medium text-red-600 {{ $errors->has('phone') ? '' : 'hidden' }}">
                    {{ $errors->first('phone') }}
                </p>
            </div>

            {{-- Fakultas & Program Studi --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="faculty" class="block text-sm font-semibold text-[#212529]">
                        Fakultas
                    </label>
                    <input
                        id="faculty"
                        name="faculty"
                        type="text"
                        maxlength="100"
                        value="{{ old('faculty', $user->faculty) }}"
                        placeholder="Contoh: Fakultas Ilmu Komputer"
                        class="mt-1.5 block w-full rounded-xl border border-[#DEE2E6] bg-white px-3.5 py-2.5 text-sm text-[#212529] transition focus:border-[#198754] focus:outline-none focus:ring-2 focus:ring-[#198754]/20"
                    />
                    <p data-error-for="faculty" class="mt-1 text-xs font-medium text-red-600 {{ $errors->has('faculty') ? '' : 'hidden' }}">
                        {{ $errors->first('faculty') }}
                    </p>
                </div>

                <div>
                    <label for="study_program" class="block text-sm font-semibold text-[#212529]">
                        Program Studi
                    </label>
                    <input
                        id="study_program"
                        name="study_program"
                        type="text"
                        maxlength="100"
                        value="{{ old('study_program', $user->study_program) }}"
                        placeholder="Contoh: Sistem Informasi"
                        class="mt-1.5 block w-full rounded-xl border border-[#DEE2E6] bg-white px-3.5 py-2.5 text-sm text-[#212529] transition focus:border-[#198754] focus:outline-none focus:ring-2 focus:ring-[#198754]/20"
                    />
                    <p data-error-for="study_program" class="mt-1 text-xs font-medium text-red-600 {{ $errors->has('study_program') ? '' : 'hidden' }}">
                        {{ $errors->first('study_program') }}
                    </p>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-col-reverse gap-3 border-t border-[#DEE2E6] pt-5 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('profile.show') }}"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-[#DEE2E6] bg-white px-5 py-2.5 text-sm font-semibold text-[#212529] transition hover:bg-[#F8FAF9]"
                >
                    Batal
                </a>

                <button
                    id="profile-submit-btn"
                    type="submit"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-xl bg-[#198754] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#146C43] disabled:cursor-not-allowed disabled:opacity-60"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
    <script type="module">
        {!! file_get_contents(resource_path('js/features/profile.js')) !!}
    </script>
@endpush