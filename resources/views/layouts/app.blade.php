<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" />
    <title>@yield('title', 'VeteranMart — Everything You Need, Right Around Campus!')</title>
    <meta
      name="description"
      content="VeteranMart is a dedicated marketplace platform connecting UPNVJ students through convenient, trusted, and affordable buying and selling experiences."
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
  </head>
  <body class="bg-white text-[#1F2937] antialiased selection:bg-[#127A3E] selection:text-white">
    <div class="min-h-screen flex flex-col">
      @auth
        <x-dashboard-navbar />
      @else
        <x-navbar />
      @endauth

      <main class="flex-1">
        @yield('content')
      </main>

      <x-footer />
    </div>

    @stack('scripts')
  </body>
</html>
