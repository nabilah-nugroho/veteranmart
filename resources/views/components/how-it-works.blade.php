@php
  $steps = [
    [
      'number' => '1.',
      'title' => 'Explore Products',
      'description' => 'Browse various products across different categories and discover items that match your needs.',
      'icon' => 'explore',
    ],
    [
      'number' => '2.',
      'title' => 'Connect with Sellers',
      'description' => 'Found something you like? Get in touch with the seller and discuss the product details.',
      'icon' => 'connect',
    ],
    [
      'number' => '3.',
      'title' => 'Make the Deal',
      'description' => 'Arrange your transaction directly with the seller and enjoy a convenient campus marketplace experience.',
      'icon' => 'deal',
    ],
  ];
@endphp

<section id="how-it-works" class="relative mt-6">
  <div class="max-w-[1100px] mx-auto px-3 min-[320px]:px-6 relative z-20 -mb-7 sm:-mb-9">
    <h2 class="how-it-works-outline text-[38px] sm:text-[50px] lg:text-[56px] font-extrabold tracking-tight leading-none select-none">
      How It Works?
    </h2>
  </div>

  <div class="how-it-works-surface pt-14 pb-16 md:pt-16 md:pb-20">
    <div class="max-w-[1040px] mx-auto px-3 min-[320px]:px-6 relative z-10">
      <div class="grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="md:col-span-5 flex justify-center">
          <img
            src="{{ asset('assets/image_4_017ffdcf.png') }}"
            alt="VeteranMart Mascot thinking with question marks"
            class="w-[260px] sm:w-[320px] lg:w-[360px] h-auto object-contain"
          />
        </div>

        <div class="md:col-span-7 space-y-5">
          @foreach ($steps as $step)
            <div class="bg-white rounded-xl border border-[#374151]/35 px-6 py-4 sm:px-7 sm:py-5 shadow-sm flex items-center gap-5 max-[320px]:flex-col max-[320px]:items-start max-[320px]:gap-2 max-[320px]:px-3">
              <div class="w-10 h-10 flex items-center justify-center text-[#127A3E] shrink-0">
                @if ($step['icon'] === 'explore')
                  <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8" />
                    <path d="m21 21-4.3-4.3" />
                  </svg>
                @elseif ($step['icon'] === 'connect')
                  <svg class="w-6 h-6 fill-[#127A3E] stroke-[#127A3E]" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                  </svg>
                @else
                  <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                    <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                    <path d="m9 15 2 2 4-4" />
                  </svg>
                @endif
              </div>

              <div class="space-y-1">
                <h3 class="text-sm sm:text-base font-bold text-[#111827]">
                  {{ $step['number'] }} {{ $step['title'] }}
                </h3>
                <p class="text-xs sm:text-[13px] leading-relaxed text-[#374151]">
                  {{ $step['description'] }}
                </p>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
