@php
  $stats = [
    ['value' => '100', 'label' => 'Community Members'],
    ['value' => '70', 'label' => 'Products Listed'],
    ['value' => '30', 'label' => 'Completed Transactions'],
  ];
@endphp

<section id="home" class="relative bg-white overflow-x-clip">
  <div
    class="relative"
    style="background: radial-gradient(circle at 76% 52%, rgba(169, 224, 154, 0.34) 0%, rgba(169, 224, 154, 0.1) 34%, rgba(255, 255, 255, 0) 62%);"
  >
    <div class="max-w-[1060px] mx-auto px-3 min-[320px]:px-6 pt-16 pb-12 md:pt-24 md:pb-20 relative">
      <div class="max-w-[540px] relative z-10">
        <h1 class="text-2xl min-[320px]:text-[32px] sm:text-[40px] lg:text-[42px] font-bold leading-[1.2] tracking-tight text-[#578A40]">
          Everything You Need,<br />
          Right Around Campus!
        </h1>

        <div class="mt-6 sm:ml-44">
          <a
            href="{{ route('login') }}"
            class="inline-flex items-center justify-start px-6 pr-10 py-2.5 text-xs sm:text-sm font-semibold text-white bg-[#127A3E] hover:bg-[#0E6332] rounded-full transition-colors duration-150 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] focus-visible:ring-offset-2"
          >
            Get Started!
          </a>
        </div>
      </div>

      <div class="mt-8 flex justify-center md:block md:mt-0 md:absolute md:right-2 lg:right-4 md:-bottom-10 z-20 pointer-events-none select-none">
        <img
          src="{{ asset('assets/image_1_c02429d4.png') }}"
          alt="VeteranMart Mascot waving"
          class="w-[260px] sm:w-[320px] lg:w-[360px] h-auto object-contain"
        />
      </div>
    </div>
  </div>

  <div class="relative z-10 bg-[#DAE9D7] border-t border-b border-[#74B45E] py-12 md:py-14">
    <div class="max-w-[980px] mx-auto px-3 min-[320px]:px-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        @foreach ($stats as $stat)
          <x-stat-card :value="$stat['value']" :label="$stat['label']" />
        @endforeach
      </div>
    </div>
  </div>
</section>
