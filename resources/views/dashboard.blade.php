@extends('layouts.dashboard', ['title' => 'Dashboard · VeteranMart'])

@section('content')
<div class="mx-auto max-w-7xl px-6 py-8 lg:px-10">
    <section class="vm-card p-6 sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#08733F]">Dashboard</p>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-[#173D29]">
            Halo, {{ auth()->user()->name }}
        </h1>
        <p class="mt-3 max-w-2xl text-[#527064]">
            Selamat datang di VeteranMart. Temukan produk kebutuhan kampus atau mulai jual produkmu.
        </p>
    </section>
</div>
@endsection
