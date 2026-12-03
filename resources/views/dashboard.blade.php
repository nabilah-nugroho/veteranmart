@extends('layouts.guest', ['title' => 'Dashboard · VeteranMart'])

@section('content')
<main class="min-h-screen bg-[#eef8f2] px-6 py-8">
    <div class="mx-auto max-w-5xl">
        <header class="flex flex-col gap-4 border-b border-[#cfe2d6] pb-6 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('landing') }}" class="text-sm font-bold text-[#08733f]">VeteranMart</a>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-[#123d29]">Halo, {{ auth()->user()->name }} 👋</h1>
                <p class="mt-2 text-sm text-[#527064]">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-[#b7d8c2] bg-white px-4 py-2 text-sm font-semibold text-[#08733f] transition hover:border-[#08733f] hover:bg-[#f5faf6] focus:outline-none focus:ring-2 focus:ring-[#08733f] focus:ring-offset-2">
                    Keluar
                </button>
            </form>
        </header>

        <section class="mt-8 rounded-3xl border border-[#d4e8db] bg-white p-8 shadow-sm">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#08733f]">Dashboard</p>
            <h2 class="mt-3 text-2xl font-bold text-[#123d29]">Selamat datang di VeteranMart</h2>
            <p class="mt-3 max-w-2xl text-[#527064]">Dashboard marketplace siap dikembangkan untuk katalog produk, favorit, dan transaksi mahasiswa UPNVJ.</p>
        </section>
    </div>
</main>
@endsection
