@extends('layouts.guest', ['title' => 'Verifikasi Email · VeteranMart'])

@section('content')
<main class="flex min-h-screen items-center justify-center bg-[#eef8f2] px-6 py-10">
    <div class="vm-card w-full max-w-lg p-8 text-center">
        <img
            src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}"
            alt="Logo VeteranMart"
            class="mx-auto mb-5 h-16 w-auto object-contain"
        >
        <h1 class="text-2xl font-bold text-[#173D29]">Verifikasi email kamu</h1>
        <p class="mt-3 text-sm leading-relaxed text-[#527064]">
            Kami sudah mengirim link verifikasi ke <strong>{{ auth()->user()->email }}</strong>.
            Cek inbox atau folder spam sebelum melanjutkan.
        </p>

        @if (session('status'))
            <x-alert type="success" class="mt-5 text-left">{{ session('status') }}</x-alert>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <x-button type="submit" variant="secondary" class="w-full">Kirim ulang link verifikasi</x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="text-sm font-semibold text-[#527064] hover:text-[#08733f]">Keluar</button>
        </form>
    </div>
</main>
@endsection
