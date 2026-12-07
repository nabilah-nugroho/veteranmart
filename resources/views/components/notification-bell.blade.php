@auth
    <div
        id="vmart-notification-bell"
        class="relative inline-flex items-center"
        data-notifications-endpoint="/api/notifications"
        data-read-endpoint-template="/api/notifications/__ID__/read"
        data-use-fixture="{{ app()->environment('production') ? 'false' : 'true' }}"
    >
        <button
            type="button"
            data-notif-trigger
            aria-label="Notifikasi"
            aria-expanded="false"
            aria-controls="vmart-notification-panel"
            class="relative inline-flex h-11 w-11 min-h-[44px] min-w-[44px] items-center justify-center rounded-full border border-gray-200 bg-white text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>

            <span
                data-notif-badge
                class="hidden absolute -top-0.5 -right-0.5 inline-flex min-w-[20px] h-5 items-center justify-center rounded-full bg-red-600 px-1.5 text-xs font-semibold leading-none text-white"
                aria-live="polite"
            >
                0
            </span>
        </button>

        <div
            id="vmart-notification-panel"
            data-notif-panel
            role="region"
            aria-label="Daftar notifikasi"
            class="hidden fixed inset-x-3 top-16 z-50 max-h-[75vh] overflow-y-auto overflow-x-hidden rounded-xl border border-gray-200 bg-white shadow-lg sm:absolute sm:inset-x-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96"
        >
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                <h2 class="text-sm font-semibold text-gray-900">Notifikasi</h2>
            </div>

            <div data-notif-loading class="hidden px-4 py-6 text-center text-sm text-gray-600">
                Memuat notifikasi...
            </div>

            <div data-notif-error class="hidden px-4 py-6 text-center" role="alert">
                <p class="mb-3 text-sm text-red-700">Gagal memuat notifikasi.</p>
                <button
                    type="button"
                    data-notif-retry
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-800 hover:bg-gray-50"
                >
                    Coba lagi
                </button>
            </div>

            <div data-notif-empty class="hidden px-4 py-8 text-center text-sm text-gray-500">
                Belum ada notifikasi
            </div>

            <ul data-notif-list class="divide-y divide-gray-100"></ul>
        </div>
    </div>
@endauth