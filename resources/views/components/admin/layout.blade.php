@props(['title' => 'Ringkasan Admin', 'subtitle' => 'Kelola aktivitas marketplace kampus dengan mudah.'])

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
<body class="bg-white text-[#1F2937] antialiased selection:bg-[#127A3E] selection:text-white" style="font-family: 'Manrope', sans-serif;">
    <div class="min-h-screen flex flex-col">
        <x-admin.header />

        <div class="flex-1 flex flex-col md:flex-row max-w-7xl w-full mx-auto">
            <x-admin.sidebar />

            <main class="flex-1 px-4 sm:px-6 py-6 [overflow-wrap:anywhere] md:px-10 md:py-8 min-w-0">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">{{ $title }}</h1>
                        @if ($subtitle)
                            <p class="mt-1 text-xs text-gray-500">{{ $subtitle }}</p>
                        @endif
                    </div>

                    @isset($action)
                        <div class="shrink-0">
                            {{ $action }}
                        </div>
                    @endisset
                </div>

                {{ $slot }}
            </main>
        </div>

        <footer class="border-t border-gray-100 py-5 px-6 lg:px-10 mt-10">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
                <span>© {{ date('Y') }} VeteranMart</span>
                <span>Dari mahasiswa, untuk mahasiswa.</span>
            </div>
        </footer>
    </div>

    <div id="admin-toast" class="fixed bottom-5 right-5 z-50 hidden max-w-sm rounded-xl px-4 py-3 text-xs font-semibold text-white shadow-lg transition-all"></div>

    <script>
        window.escapeHtml = function (value) {
             if (value === null || value === undefined) return '';
             return String(value)
             .replace(/&/g, '&amp;')
             .replace(/</g, '&lt;')
             .replace(/>/g, '&gt;')
             .replace(/"/g, '&quot;')
             .replace(/'/g, '&#039;');
        };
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
            toast.className = 'fixed bottom-5 right-5 z-50 max-w-sm rounded-xl px-4 py-3 text-xs font-semibold text-white shadow-lg transition-all ' +
                (type === 'error' ? 'bg-red-600' : 'bg-[#127A3E]');
            toast.classList.remove('hidden');
            clearTimeout(window._adminToastTimer);
            window._adminToastTimer = setTimeout(() => toast.classList.add('hidden'), 3200);
        };
    </script>
    @stack('scripts')
</body>
</html>
