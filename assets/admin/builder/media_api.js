// Calls of the media library endpoints.

export async function listMedia(url, { query = '', page = 1, path = '' } = {}) {
    const params = new URLSearchParams();
    if (query) params.set('q', query);
    if (page > 1) params.set('page', String(page));
    if (path) params.set('path', path);

    const response = await fetch(`${url}${url.includes('?') ? '&' : '?'}${params}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (!response.ok) throw new Error(`HTTP ${response.status}`);

    return response.json();
}

/** Sends a file (a new upload or a cropped copy) and resolves with the created media. */
export async function uploadMedia(url, csrf, file, { name = '', source = null } = {}) {
    const body = new FormData();
    body.set('file', file, file.name);
    if (name) body.set('name', name);
    // Media the file was cropped from: the server copies its translations.
    if (source) body.set('source', String(source));

    const response = await fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
        body,
    });
    const payload = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(payload.error ?? `HTTP ${response.status}`);

    return payload;
}
