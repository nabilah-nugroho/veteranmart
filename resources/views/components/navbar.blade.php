@php
  $navLinks = [
    ['id' => 'home', 'label' => 'Home'],
    ['id' => 'why-veteranmart', 'label' => 'Why Veteranmart?'],
    ['id' => 'how-it-works', 'label' => 'How It Works'],
  ];
@endphp

<header class="sticky top-0 z-40 bg-white border-b border-[#E5E7EB]">
  <div class="max-w-[1280px] mx-auto px-6 lg:px-10 h-[72px] flex items-center justify-between gap-8">
    <a
      href="{{ route('landing') }}#home"
      class="inline-flex items-center gap-2.5 whitespace-nowrap shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] rounded-lg"
    >
      <img
        src="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}"
        alt="VeteranMart Logo"
        class="h-9 w-auto object-contain shrink-0"
      />
      <span class="text-xl font-bold tracking-tight text-[#127A3E]">VeteranMart</span>
    </a>

    <nav aria-label="Main navigation" class="hidden md:flex items-center gap-9">
      @foreach ($navLinks as $item)
        <a
          href="#{{ $item['id'] }}"
          class="text-sm font-medium text-[#1F2937] hover:text-[#127A3E] transition-colors duration-150 whitespace-nowrap shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] rounded"
        >
          {{ $item['label'] }}
        </a>
      @endforeach
    </nav>

    <div class="flex items-center gap-3 shrink-0">
      <a
        href="{{ route('login') }}"
        class="hidden md:inline-flex items-center justify-center px-9 py-2.5 text-sm font-semibold text-white bg-[#127A3E] hover:bg-[#0E6332] rounded-full transition-colors duration-150 whitespace-nowrap shrink-0 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#127A3E] focus-visible:ring-offset-2"
      >
        Sign Up
      </a>

      <button
        type="button"
        id="mobile-menu-toggle"
        aria-expanded="false"
        aria-controls="mobile-menu-panel"
        aria-label="Open navigation menu"
        class="md:hidden inline-flex items-center justify-center w-11 h-11 text-[#1F2937] hover:bg-neutral-100 rounded-lg transition-colors cursor-pointer"
      >
        <svg id="mobile-icon-open" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="3" y1="6" x2="21" y2="6" />
          <line x1="3" y1="12" x2="21" y2="12" />
          <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
        <svg id="mobile-icon-close" class="w-5 h-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="18" y1="6" x2="6" y2="18" />
          <line x1="6" y1="6" x2="18" y2="18" />
        </svg>
      </button>
    </div>
  </div>

  <div id="mobile-menu-panel" class="hidden md:hidden border-t border-[#E5E7EB] bg-white px-6 py-4 space-y-3">
    <nav aria-label="Mobile navigation" class="flex flex-col gap-1">
      @foreach ($navLinks as $item)
        <a
          href="#{{ $item['id'] }}"
          class="mobile-nav-link py-2.5 text-sm font-medium text-[#1F2937] hover:text-[#127A3E]"
        >
          {{ $item['label'] }}
        </a>
      @endforeach
    </nav>
    <a
      href="{{ route('login') }}"
      class="w-full py-2.5 px-6 text-sm font-semibold text-white bg-[#127A3E] hover:bg-[#0E6332] rounded-full transition-colors cursor-pointer"
    >
      Sign Up
    </a>
  </div>
</header>

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('mobile-menu-toggle');
    const panel = document.getElementById('mobile-menu-panel');
    const iconOpen = document.getElementById('mobile-icon-open');
    const iconClose = document.getElementById('mobile-icon-close');

    if (!toggle || !panel) return;

    const setMenuState = (open) => {
      panel.classList.toggle('hidden', !open);
      iconOpen?.classList.toggle('hidden', open);
      iconClose?.classList.toggle('hidden', !open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggle.addEventListener('click', () => {
      const isCurrentlyOpen = !panel.classList.contains('hidden');
      setMenuState(!isCurrentlyOpen);
    });

    panel.querySelectorAll('.mobile-nav-link').forEach((link) => {
      link.addEventListener('click', () => setMenuState(false));
    });
  });
</script>
@endpush
