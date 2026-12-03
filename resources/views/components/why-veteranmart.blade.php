@php
  $slides = [
    [
      'title' => 'Affordable Campus Deals',
      'description' => 'Temukan perlengkapan kuliah, kebutuhan kos, dan barang pilihan mahasiswa dengan harga bersahabat tanpa biaya perantara tinggi.',
      'image' => asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png'),
      'alt' => 'VeteranMart Shopping Bag Mascot',
    ],
    [
      'title' => 'Trusted Student Community',
      'description' => 'Bertransaksi dengan sesama mahasiswa UPNVJ dalam lingkungan komunitas kampus.',
      'image' => asset('assets/image_1_c02429d4.png'),
      'alt' => 'VeteranMart Student Community Mascot',
    ],
    [
      'title' => 'Convenient On-Campus Meetup',
      'description' => 'Atur janji temu langsung di sekitar area kampus dengan aman, cepat, dan praktis sesuai jadwal kuliahmu.',
      'image' => asset('assets/image_4_017ffdcf.png'),
      'alt' => 'VeteranMart Thinking Mascot',
    ],
  ];
@endphp

<section id="why-veteranmart" class="overflow-x-clip bg-white pb-20 pt-16 md:pb-24 md:pt-20">
  <div class="mx-auto max-w-[680px] px-6 text-center">
    <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">
      <span class="text-[#111827]">Why </span>
  <span class="bg-gradient-to-r from-[#0B5D32] via-[#199653] to-[#75C99A] bg-clip-text text-transparent">
      Veteranmart?
</span>    </h2>

    <p class="mt-4 text-sm leading-relaxed text-[#1F2937] sm:text-[15px]">
      VeteranMart is more than just a marketplace. It's a dedicated platform designed to connect
      UPNVJ students through convenient, trusted, and affordable buying and selling experiences. We
      make it easier for students to find what they need while supporting a stronger campus
      community.
    </p>
  </div>

  <div class="relative mx-auto mt-12 w-full max-w-[1440px] px-4 sm:px-6" data-why-carousel data-slides='@json($slides)'>
    <div class="flex items-stretch justify-center gap-6 lg:gap-10">
      <button
        type="button"
        data-carousel-previous
        class="-ml-44 hidden w-[320px] shrink-0 cursor-pointer items-center justify-end rounded-2xl border border-[#86EFAC] bg-white p-8 text-left opacity-80 transition-opacity duration-150 hover:opacity-100 lg:flex xl:w-[380px]"
      >
        <div class="max-w-[200px] space-y-2">
          <h3 data-carousel-previous-title class="text-lg font-bold text-[#111827]">{{ $slides[0]['title'] }}</h3>
          <p data-carousel-previous-description class="line-clamp-3 text-xs leading-relaxed text-[#4B5563]">{{ $slides[0]['description'] }}</p>
        </div>
      </button>

      <div class="flex w-full max-w-[660px] shrink-0 flex-col items-center gap-6 rounded-2xl border border-[#34D399] bg-white px-6 py-8 shadow-[0_0_28px_rgba(52,211,153,0.22)] transition-all duration-200 sm:flex-row sm:gap-8 sm:px-10 sm:py-10">
        <div class="flex w-40 shrink-0 items-center justify-center sm:w-48">
          <img
            data-carousel-image
            src="{{ $slides[1]['image'] }}"
            alt="{{ $slides[1]['alt'] }}"
            class="h-36 w-full object-contain sm:h-40"
          />
        </div>

        <div class="space-y-2.5 text-center sm:text-left">
          <h3 data-carousel-title class="text-xl font-bold text-[#111827] sm:text-2xl">{{ $slides[1]['title'] }}</h3>
          <p data-carousel-description class="max-w-[34ch] text-sm leading-relaxed text-[#1F2937]">
            {{ $slides[1]['description'] }}
          </p>
        </div>
      </div>

      <button
        type="button"
        data-carousel-next
        class="-mr-44 hidden w-[320px] shrink-0 cursor-pointer items-center justify-start rounded-2xl border border-[#86EFAC] bg-white p-8 text-left opacity-80 transition-opacity duration-150 hover:opacity-100 lg:flex xl:w-[380px]"
      >
        <div class="max-w-[200px] space-y-2">
          <h3 data-carousel-next-title class="text-lg font-bold text-[#111827]">{{ $slides[2]['title'] }}</h3>
          <p data-carousel-next-description class="line-clamp-3 text-xs leading-relaxed text-[#4B5563]">{{ $slides[2]['description'] }}</p>
        </div>
      </button>
    </div>

    <div class="mt-8 flex items-center justify-center gap-3" role="tablist" aria-label="Feature slides">
      @foreach ($slides as $idx => $slide)
        <button
          type="button"
          role="tab"
          data-carousel-dot="{{ $idx }}"
          aria-selected="{{ $idx === 1 ? 'true' : 'false' }}"
          aria-label="Slide {{ $idx + 1 }}: {{ $slide['title'] }}"
          class="carousel-dot rounded-full transition-all duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] focus-visible:ring-offset-2 {{ $idx === 1 ? 'h-4 w-4 bg-[#127A3E]' : 'h-2.5 w-2.5 bg-[#4B5563] hover:bg-[#127A3E]/70' }}"
        ></button>
      @endforeach
    </div>
  </div>
</section>
