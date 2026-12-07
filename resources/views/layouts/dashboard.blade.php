<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" />
    <title>{{ $title ?? 'Dashboard · VeteranMart' }}</title>
    <meta name="description" content="Dashboard VeteranMart untuk mahasiswa UPNVJ." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
  </head>
  <body class="min-h-screen bg-[#eef8f2] text-[#1F2937] antialiased selection:bg-[#127A3E] selection:text-white">
    <x-dashboard-navbar />

    <main class="min-h-[calc(100vh-72px)]">
      @yield('content')
    </main>

    @stack('scripts')
  </body>
</html>
