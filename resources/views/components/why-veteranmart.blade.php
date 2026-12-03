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

<section id="why-veteranmart" class="bg-white pt-16 pb-20 md:pt-20 md:pb-24 overflow-x-clip">
  <div class="max-w-[680px] mx-auto px-6 text-center">
    <h2 class="text-3xl sm:text-4xl font-bold tracking-tight">
      <span class="text-[#111827]">Why </span>
      <span class="text-[#127A3E]">Veteranmart?</span>
    </h2>

    <p class="mt-4 text-sm sm:text-[15px] leading-relaxed text-[#1F2937]">
      VeteranMart is more than just a marketplace. It's a dedicated platform designed to connect
      UPNVJ students through convenient, trusted, and affordable buying and selling experiences. We
      make it easier for students to find what they need while supporting a stronger campus
      community.
    </p>
  </div>

  <div class="mt-12 relative w-full max-w-[1440px] mx-auto px-4 sm:px-6" id="why-carousel" data-slides='@json($slides)'>
    <div class="flex items-stretch justify-center gap-6 lg:gap-10">
      <button
        type="button"
        id="carousel-prev-card"
        class="hidden lg:flex w-[320px] xl:w-[380px] -ml-44 shrink-0 rounded-2xl border border-[#86EFAC] bg-white p-8 items-center justify-end text-left opacity-80 hover:opacity-100 transition-opacity duration-150 cursor-pointer"
      >
        <div class="max-w-[200px] space-y-2">
          <h3 id="carousel-prev-title" class="text-lg font-bold text-[#111827]">{{ $slides[0]['title'] }}</h3>
          <p id="carousel-prev-desc" class="text-xs leading-relaxed text-[#4B5563] line-clamp-3">{{ $slides[0]['description'] }}</p>
        </div>
      </button>

      <div class="w-full max-w-[660px] shrink-0 rounded-2xl border border-[#34D399] bg-white px-6 py-8 sm:px-10 sm:py-10 shadow-[0_0_28px_rgba(52,211,153,0.22)] flex flex-col sm:flex-row items-center gap-6 sm:gap-8 transition-all duration-200">
        <div class="w-40 sm:w-48 shrink-0 flex items-center justify-center">
          <img
            id="carousel-active-img"
            src="{{ $slides[1]['image'] }}"
            alt="{{ $slides[1]['alt'] }}"
            class="w-full h-36 sm:h-40 object-contain"
          />
        </div>

        <div class="text-center sm:text-left space-y-2.5">
          <h3 id="carousel-active-title" class="text-xl sm:text-2xl font-bold text-[#111827]">{{ $slides[1]['title'] }}</h3>
          <p id="carousel-active-desc" class="text-sm leading-relaxed text-[#1F2937] max-w-[34ch]">
            {{ $slides[1]['description'] }}
          </p>
        </div>
      </div>

      <button
        type="button"
        id="carousel-next-card"
        class="hidden lg:flex w-[320px] xl:w-[380px] -mr-44 shrink-0 rounded-2xl border border-[#86EFAC] bg-white p-8 items-center justify-start text-left opacity-80 hover:opacity-100 transition-opacity duration-150 cursor-pointer"
      >
        <div class="max-w-[200px] space-y-2">
          <h3 id="carousel-next-title" class="text-lg font-bold text-[#111827]">{{ $slides[2]['title'] }}</h3>
          <p id="carousel-next-desc" class="text-xs leading-relaxed text-[#4B5563] line-clamp-3">{{ $slides[2]['description'] }}</p>
        </div>
      </button>
    </div>

    <div class="mt-8 flex items-center justify-center gap-3" role="tablist" aria-label="Feature slides">
      @foreach ($slides as $idx => $slide)
        <button
          type="button"
          role="tab"
          data-slide-dot="{{ $idx }}"
          aria-selected="{{ $idx === 1 ? 'true' : 'false' }}"
          aria-label="Slide {{ $idx + 1 }}: {{ $slide['title'] }}"
          class="carousel-dot rounded-full transition-all duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] focus-visible:ring-offset-2 {{ $idx === 1 ? 'w-4 h-4 bg-[#127A3E]' : 'w-2.5 h-2.5 bg-[#4B5563] hover:bg-[#127A3E]/70' }}"
        ></button>
      @endforeach
    </div>
  </div>
</section>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('why-carousel');
    if (!root) return;

    const slides = JSON.parse(root.dataset.slides || '[]');
    let activeIndex = 1;

    const prevCard = document.getElementById('carousel-prev-card');
    const nextCard = document.getElementById('carousel-next-card');
    const prevTitle = document.getElementById('carousel-prev-title');
    const prevDesc = document.getElementById('carousel-prev-desc');
    const nextTitle = document.getElementById('carousel-next-title');
    const nextDesc = document.getElementById('carousel-next-desc');
    const activeImg = document.getElementById('carousel-active-img');
    const activeTitle = document.getElementById('carousel-active-title');
    const activeDesc = document.getElementById('carousel-active-desc');
    const dots = root.querySelectorAll('.carousel-dot');

    const render = (index) => {
      activeIndex = index;
      const prevIdx = (index - 1 + slides.length) % slides.length;
      const nextIdx = (index + 1) % slides.length;

      const cur = slides[index];
      const prev = slides[prevIdx];
      const next = slides[nextIdx];

      if (activeImg) {
        activeImg.src = cur.image;
        activeImg.alt = cur.alt;
      }
      if (activeTitle) activeTitle.textContent = cur.title;
      if (activeDesc) activeDesc.textContent = cur.description;
      if (prevTitle) prevTitle.textContent = prev.title;
      if (prevDesc) prevDesc.textContent = prev.description;
      if (nextTitle) nextTitle.textContent = next.title;
      if (nextDesc) nextDesc.textContent = next.description;

      dots.forEach((dot, idx) => {
        const isCurrent = idx === index;
        dot.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
        dot.className = `carousel-dot rounded-full transition-all duration-150 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] focus-visible:ring-offset-2 ${
          isCurrent ? 'w-4 h-4 bg-[#127A3E]' : 'w-2.5 h-2.5 bg-[#4B5563] hover:bg-[#127A3E]/70'
        }`;
      });
    };

    prevCard?.addEventListener('click', () => {
      render((activeIndex - 1 + slides.length) % slides.length);
    });

    nextCard?.addEventListener('click', () => {
      render((activeIndex + 1) % slides.length);
    });

    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const idx = Number(dot.getAttribute('data-slide-dot'));
        if (!Number.isNaN(idx)) render(idx);
      });
    });
  });
</script>
@endpush
