@php
  $navLinks = [
    ['id' => 'home', 'label' => 'Home'],
    ['id' => 'why-veteranmart', 'label' => 'Why Veteranmart?'],
    ['id' => 'how-it-works', 'label' => 'How It Works'],
  ];
@endphp

<header
  id="main-navbar"
  class="sticky top-0 z-40 px-0 pt-0 transition-all duration-500 ease-in-out"
>
  {{-- Gradient Border --}}
  <div
    id="navbar-container"
    class="bg-gradient-to-r from-[#127A3E] via-[#65B96E] to-[#D6B85A] p-[1.5px] transition-all duration-500 ease-in-out"
  >
    <div
      id="navbar-surface"
      class="bg-white transition-all duration-500 ease-in-out"
    >

      {{-- Main Navbar --}}
      <div class="max-w-[1280px] mx-auto px-3 min-[320px]:px-6 lg:px-10 h-[72px] flex items-center justify-between gap-2 md:gap-8">

        <x-brand-logo
          href="{{ route('landing') }}#home"
          class="shrink-0 max-[279px]:[&>span]:sr-only focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] rounded-lg"
        />

        {{-- Desktop Navigation --}}
        <nav aria-label="Main navigation" class="hidden md:flex items-center gap-9">
          @foreach ($navLinks as $item)
            <a
              href="#{{ $item['id'] }}"
              class="text-sm font-medium text-[#1F2937] hover:text-[#127A3E] transition-colors duration-150 whitespace-nowrap shrink-0"
            >
              {{ $item['label'] }}
            </a>
          @endforeach
        </nav>

        {{-- Actions --}}
        <div class="flex items-center gap-3 shrink-0">

          <x-button
            href="{{ route('register') }}"
            variant="primary-pill"
            class="hidden md:inline-flex px-9 py-2.5 whitespace-nowrap shrink-0"
          >
            Sign Up
          </x-button>

          {{-- Mobile Menu Toggle --}}
          <button
            type="button"
            data-mobile-menu-toggle
            aria-expanded="false"
            aria-controls="mobile-menu-panel"
            aria-label="Open navigation menu"
            class="md:hidden inline-flex items-center justify-center w-11 h-11 text-[#1F2937] hover:bg-neutral-100 rounded-lg transition-colors cursor-pointer"
          >
            <svg data-mobile-menu-icon="open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="3" y1="6" x2="21" y2="6" />
              <line x1="3" y1="12" x2="21" y2="12" />
              <line x1="3" y1="18" x2="21" y2="18" />
            </svg>

            <svg data-mobile-menu-icon="close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>

        </div>
      </div>

      {{-- Mobile Menu --}}
      <div
        id="mobile-menu-panel"
        data-mobile-menu-panel
        class="hidden max-h-[calc(100dvh-76px)] overflow-y-auto md:hidden border-t border-[#E5E7EB] bg-white px-6 py-4 space-y-3"
      >
        <nav aria-label="Mobile navigation" class="flex flex-col gap-1">
          @foreach ($navLinks as $item)
            <a
              href="#{{ $item['id'] }}"
              data-mobile-menu-link
              class="py-2.5 text-sm font-medium text-[#1F2937] hover:text-[#127A3E]"
            >
              {{ $item['label'] }}
            </a>
          @endforeach
        </nav>

        <x-button
          href="{{ route('register') }}"
          variant="primary-pill"
          class="w-full py-2.5 px-6"
        >
          Sign Up
        </x-button>
      </div>

    </div>
  </div>
</header>