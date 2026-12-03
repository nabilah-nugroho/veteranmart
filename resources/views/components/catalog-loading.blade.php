{{-- Animasi loading saat mengambil data --}}
@props(['text' => 'Memuat data...'])

<div class="flex flex-col items-center justify-center py-12 text-center">
    <div class="w-10 h-10 border-4 border-gray-200 border-t-[#127A3E] rounded-full animate-spin mb-3"></div>
    <p class="text-sm font-medium text-gray-600">{{ $text }}</p>
</div>