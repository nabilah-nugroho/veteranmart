@extends('layouts.guest', ['title' => 'Masuk · VeteranMart'])

@section('content')
@section('title', 'Masuk · VeteranMart')
<main class="min-h-screen bg-gradient-to-br from-[#e1f3e8] to-[#f5faf6]">
    <div class="grid min-h-screen lg:grid-cols-[1.3fr_1fr]">
        <section class="relative hidden overflow-hidden lg:block" aria-label="Tentang VeteranMart">
            <img
                src="{{ asset('assets/image.png') }}"
                alt="Ilustrasi VeteranMart"
                class="absolute inset-0 h-full w-full object-cover"
            >
        </section>

        <section class="flex items-center justify-center px-6 py-10 sm:px-10 lg:px-12">
            <div class="w-full max-w-md">
                <div class="mb-7 text-center">
                    <img
                        src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}"
                        alt="Logo VeteranMart"
                        class="mx-auto mb-4 h-16 w-auto object-contain"
                    >
                    <p class="mb-1.5 text-xs font-semibold uppercase tracking-[0.25em] text-[#08733f]">
                        VeteranMart
                    </p>
                    <h1 class="text-3xl font-bold tracking-tight text-[#173D29]">
                        Selamat datang
                    </h1>
                    <p class="mt-2 text-sm leading-relaxed text-[#527064]">
                        Masuk untuk mulai bertransaksi di lingkungan UPNVJ.
                    </p>
                </div>

                <div class="vm-card p-6 shadow-xl shadow-[#145c38]/10 sm:p-8">
                    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                        @csrf

                        <x-input
                            name="email"
                            label="Email mahasiswa"
                            type="email"
                            placeholder="NIM@mahasiswa.upnvj.ac.id"
                            autocomplete="email"
                            autofocus
                            required
                        />

                        <x-input
                            name="password"
                            label="Password"
                            type="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        />

                        <label class="inline-flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-[#cfe2d6] text-[#08733f] focus:ring-[#08733f]"
                            >
                            <span>Ingat saya</span>
                        </label>

                        <x-button type="submit" class="w-full">
                            Masuk ke VeteranMart
                        </x-button>
                    </form>

                    <x-alert type="success" class="mt-6 text-xs">
                        <p class="mb-3 font-semibold text-[#08733f]">Akun dummy untuk demo</p>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <p class="font-semibold text-[#123d29]">Buyer</p>
                                <p class="mt-0.5 truncate">2510514020@mahasiswa.upnvj.ac.id</p>
                                <p>Pass: <span class="font-mono text-[#123d29]">password</span></p>
                            </div>
                            <div>
                                <p class="font-semibold text-[#123d29]">Seller</p>
                                <p class="mt-0.5 truncate">2510514021@mahasiswa.upnvj.ac.id</p>
                                <p>Pass: <span class="font-mono text-[#123d29]">password</span></p>
                            </div>
                            <div>
                                <p class="font-semibold text-[#123d29]">Mahasiswa 2</p>
                                <p class="mt-0.5 truncate">2510514022@mahasiswa.upnvj.ac.id</p>
                                <p>Pass: <span class="font-mono text-[#123d29]">password</span></p>
                            </div>
                            <div>
                                <p class="font-semibold text-[#123d29]">Admin</p>
                                <p class="mt-0.5 truncate">admin@upnvj.ac.id</p>
                                <p>Pass: <span class="font-mono text-[#123d29]">password</span></p>
                            </div>
                        </div>
                    </x-alert>
                </div>

                <p class="mt-6 text-center text-xs text-[#6b8b7b]">
                    Gunakan email resmi UPNVJ untuk masuk.
                    <a href="{{ route('register') }}" class="font-bold text-[#08733f] hover:underline">Daftar akun</a>
                </p>
            </div>
        </section>
    </div>
</main>
@endsection
