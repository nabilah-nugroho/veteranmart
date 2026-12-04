document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('profile-edit-form');
    if (!form) {
        return;
    }

    const submitBtn = document.getElementById('profile-submit-btn');
    const alertBox = document.getElementById('profile-alert');
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    const clearFieldErrors = () => {
        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });
    };

    const showAlert = (message, isSuccess = true) => {
        if (!alertBox) {
            return;
        }
        alertBox.textContent = message;
        alertBox.classList.remove(
            'hidden',
            'border-[#198754]/30',
            'bg-[#EAF7EF]',
            'text-[#146C43]',
            'border-red-200',
            'bg-red-50',
            'text-red-700'
        );

        if (isSuccess) {
            alertBox.classList.add(
                'border-[#198754]/30',
                'bg-[#EAF7EF]',
                'text-[#146C43]'
            );
        } else {
            alertBox.classList.add(
                'border-red-200',
                'bg-red-50',
                'text-red-700'
            );
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFieldErrors();

        const apiUrl = form.getAttribute('data-api-url') || '/api/me';
        const redirectUrl = form.getAttribute('data-redirect-url') || '/profile';
        const formData = new FormData(form);

        const payload = {
            name: String(formData.get('name') ?? '').trim(),
            phone: String(formData.get('phone') ?? '').trim() || null,
            faculty: String(formData.get('faculty') ?? '').trim() || null,
            study_program: String(formData.get('study_program') ?? '').trim() || null,
        };

        const originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';
        }

        try {
            const response = await fetch(apiUrl, {
                method: 'PATCH',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                },
                body: JSON.stringify(payload),
            });

            const result = await response.json().catch(() => ({}));

            if (response.status === 404) {
                // Fallback ke submit form web biasa jika endpoint API belum digabung di routes/api.php
                form.submit();
                return;
            }

            if (response.status === 422 && result.errors) {
                Object.entries(result.errors).forEach(([field, messages]) => {
                    const errorEl = form.querySelector(`[data-error-for="${field}"]`);
                    if (errorEl && Array.isArray(messages) && messages.length > 0) {
                        errorEl.textContent = messages[0];
                        errorEl.classList.remove('hidden');
                    }
                });
                showAlert('Periksa kembali data profil yang kamu masukkan.', false);
                return;
            }

            if (!response.ok) {
                showAlert(
                    result.message || 'Terjadi kesalahan saat menyimpan perubahan profil.',
                    false
                );
                return;
            }

            showAlert(result.message || 'Perubahan berhasil disimpan.', true);

            window.setTimeout(() => {
                window.location.href = redirectUrl;
            }, 600);
        } catch (error) {
            showAlert('Koneksi terputus. Silakan coba lagi beberapa saat.', false);
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        }
    });
});