document.addEventListener('DOMContentLoaded', () => {
    const statElements = document.querySelectorAll('[data-stat]');
    if (!statElements.length) {
        return;
    }

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    fetch('/api/dashboard/summary', {
        method: 'GET',
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
        },
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error('Gagal memuat ringkasan dashboard.');
            }
            return response.json();
        })
        .then((payload) => {
            const stats = payload?.data?.stats;
            if (!stats) {
                return;
            }

            statElements.forEach((el) => {
                const key = el.getAttribute('data-stat');
                if (key && Object.prototype.hasOwnProperty.call(stats, key)) {
                    const numericValue = Number(stats[key]) || 0;
                    el.textContent = numericValue.toLocaleString('id-ID');
                }
            });
        })
        .catch(() => {
            // Tetap mempertahankan data server-side render jika request API gagal
        });
});