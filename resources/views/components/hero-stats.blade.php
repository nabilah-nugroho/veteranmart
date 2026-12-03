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
    <div class="max-w-[1060px] mx-auto px-6 pt-16 pb-12 md:pt-24 md:pb-20 relative">
      <div class="max-w-[540px] relative z-10">
        <h1 class="text-[32px] sm:text-[40px] lg:text-[42px] font-bold leading-[1.2] tracking-tight text-[#578A40]">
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
    <div class="max-w-[980px] mx-auto px-6">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
        @foreach ($stats as $stat)
          <div class="bg-white rounded-2xl px-6 py-5 shadow-[0_8px_22px_rgba(18,122,62,0.12)] flex items-center gap-4">
            <div
              aria-hidden="true"
              class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#A6EC94] to-[#63D170] flex items-center justify-center shrink-0 shadow-[0_3px_10px_rgba(99,209,112,0.35)]"
            >
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none">
                <path
                  d="M4 5.5C4 4.12 5.12 3 6.5 3H17.5C18.88 3 20 4.12 20 5.5V14.5C20 15.88 18.88 17 17.5 17H9.2L5.1 20.4C4.65 20.77 4 20.45 4 19.87V5.5Z"
                  fill="white"
                  fill-opacity="0.92"
                />
                <rect x="7.5" y="7.5" width="9" height="1.7" rx="0.85" fill="#63D170" />
                <rect x="7.5" y="10.8" width="6.5" height="1.7" rx="0.85" fill="#63D170" />
              </svg>
            </div>
            <div>
              <div class="text-[32px] font-bold text-[#127A3E] leading-none tabular-nums">
                {{ $stat['value'] }}
              </div>
              <div class="text-xs font-medium text-[#6B7280] mt-1.5">{{ $stat['label'] }}</div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>
