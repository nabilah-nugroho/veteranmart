async function apiFetch(url, options = {}) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    const { headers: customHeaders = {}, body, ...requestOptions } = options;
    const isFormData = body instanceof FormData;

    const response = await fetch(url, {
        ...requestOptions,
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json',
            ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            ...(body && !isFormData ? { 'Content-Type': 'application/json' } : {}),
            ...customHeaders,
        },
        ...(body !== undefined ? { body } : {}),
    });

    const contentType = response.headers.get('content-type') || '';
    const payload = contentType.includes('application/json')
        ? await response.json()
        : await response.text();

    if (!response.ok) {
        const error = new Error(payload?.message || 'Terjadi kesalahan pada server.');
        error.status = response.status;
        error.payload = payload;
        throw error;
    }

    return payload;
}

export { apiFetch };
