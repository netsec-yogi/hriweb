/** Small JSON client for admin endpoints used outside Inertia page visits (media picker, field lookups). */
function xsrf(): string {
    const m = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return m ? decodeURIComponent(m[1]) : '';
}

export class ApiError extends Error {
    constructor(message: string, public errors: Record<string, string[]> = {}, public status = 0) {
        super(message);
    }
}

export async function api<T = any>(url: string, init: { method?: string; body?: FormData | Record<string, unknown> } = {}): Promise<T> {
    const isForm = init.body instanceof FormData;
    const res = await fetch(url, {
        method: init.method ?? 'GET',
        credentials: 'same-origin',
        headers: {
            Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-XSRF-TOKEN': xsrf(),
            ...(init.body && !isForm ? { 'Content-Type': 'application/json' } : {}),
        },
        body: init.body ? (isForm ? (init.body as FormData) : JSON.stringify(init.body)) : undefined,
    });
    if (res.status === 204) return undefined as T;
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
        const errs = (data?.errors ?? {}) as Record<string, string[]>;
        const first = Object.values(errs)[0]?.[0];
        throw new ApiError(first ?? data?.message ?? (res.status === 419 ? 'Your session expired. Reload the page.' : `Request failed (${res.status}).`), errs, res.status);
    }
    return data as T;
}
