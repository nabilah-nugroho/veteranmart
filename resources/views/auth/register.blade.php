@extends('layouts.guest', ['title' => 'Daftar · VeteranMart'])

@section('content')
<main class="min-h-screen bg-gradient-to-br from-[#e1f3e8] to-[#f5faf6] px-6 py-10">
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-7 text-center">
            <img
                src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}"
                alt="Logo VeteranMart"
                class="mx-auto mb-4 h-14 w-auto object-contain"
            >
            <p class="mb-1.5 text-xs font-semibold uppercase tracking-[0.25em] text-[#08733f]">VeteranMart</p>
            <h1 class="text-3xl font-bold tracking-tight text-[#173D29]">Buat akun</h1>
            <p class="mt-2 text-sm text-[#527064]">Gunakan email resmi UPNVJ untuk mendaftar.</p>
        </div>

        <div class="vm-card p-6 sm:p-8">
            <form method="POST" action="{{ route('register.store') }}" class="grid gap-5 sm:grid-cols-2">
                @csrf

                <x-input name="name" label="Nama lengkap" placeholder="Nama lengkap" required />
                <x-input name="email" label="Email UPNVJ" type="email" placeholder="2510514020@mahasiswa.upnvj.ac.id" required />
                <x-input name="phone" label="Nomor telepon" type="tel" placeholder="081234567890" autocomplete="tel" required />
                <x-input name="nim" label="NIM mahasiswa" placeholder="2510514020" />
                <x-input name="faculty" label="Fakultas" placeholder="Fakultas" required />
                <x-input name="study_program" label="Program studi" placeholder="Program studi" required />
                <div></div>
                <x-input name="password" label="Password" type="password" autocomplete="new-password" required />
                <x-input name="password_confirmation" label="Konfirmasi password" type="password" autocomplete="new-password" required />

                <div class="sm:col-span-2">
                    <x-button type="submit" class="w-full">Daftar dan verifikasi email</x-button>
                </div>
            </form>

            <p class="mt-5 text-center text-sm text-[#527064]">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-bold text-[#08733f] hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</main>
@endsection
