@props(['title' => 'Admin Panel', 'subtitle' => 'Kelola data dan aktivitas VeteranMart'])

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <link rel="icon" type="image/png" href="{{ asset('assets/Cute_Green_Shopping_Bag_Orbit_Mascot_1_4391743d.png') }}" />
    <title>{{ $title }} — VeteranMart Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#1F2937] antialiased selection:bg-[#127A3E] selection:text-white" style="font-family: 'Manrope', sans-serif;">
    <div class="min-h-screen flex">
        <x-admin.sidebar />

        <div class="flex-1 flex flex-col min-w-0">
            <x-admin.header :title="$title" :subtitle="$subtitle" />

            <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>

    <div id="admin-toast" class="fixed bottom-5 right-5 z-50 hidden max-w-sm rounded-xl px-4 py-3 text-sm font-medium text-white shadow-lg transition-all"></div>

    <script>
        window.adminFetch = async function (url, options = {}) {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                ...(options.headers || {}),
            };
            const response = await fetch(url, {
                credentials: 'same-origin',
                ...options,
                headers,
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) {
                throw new Error(data.message || 'Terjadi kesalahan pada server.');
            }
            return data;
        };

        window.showAdminToast = function (message, type = 'success') {
            const toast = document.getElementById('admin-toast');
            if (!toast) return;
            toast.textContent = message;
            toast.className = 'fixed bottom-5 right-5 z-50 max-w-sm rounded-xl px-4 py-3 text-sm font-semibold text-white shadow-lg transition-all ' +
                (type === 'error' ? 'bg-red-600' : 'bg-[#127A3E]');
            toast.classList.remove('hidden');
            clearTimeout(window._adminToastTimer);
            window._adminToastTimer = setTimeout(() => toast.classList.add('hidden'), 3200);
        };
    </script>
    @stack('scripts')
</body>
</html>