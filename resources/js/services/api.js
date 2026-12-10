import { reactive } from 'vue';

const savedToken = localStorage.getItem('sp_token') || localStorage.getItem('em_token') || '';
let savedUser = null;
try {
    savedUser = JSON.parse(localStorage.getItem('sp_user') || localStorage.getItem('em_user') || 'null');
} catch (_) {
    savedUser = null;
}

export const authStore = reactive({
    token: savedToken,
    user: savedUser,
    toasts: [],
});

export function setSession(token, user) {
    authStore.token = token;
    authStore.user = user;
    localStorage.setItem('sp_token', token);
    localStorage.setItem('sp_user', JSON.stringify(user));
    localStorage.removeItem('em_token');
    localStorage.removeItem('em_user');
}

export function clearSession() {
    authStore.token = '';
    authStore.user = null;
    localStorage.removeItem('sp_token');
    localStorage.removeItem('sp_user');
    localStorage.removeItem('em_token');
    localStorage.removeItem('em_user');
}

let toastId = 1;
export function notify(message, type = 'success') {
    const id = toastId++;
    authStore.toasts.push({ id, message, type });
    setTimeout(() => {
        const idx = authStore.toasts.findIndex(t => t.id === id);
        if (idx !== -1) authStore.toasts.splice(idx, 1);
    }, 4500);
}

export async function api(url, options = {}) {
    const headers = {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...(options.headers || {}),
    };
    if (authStore.token) {
        headers.Authorization = `Bearer ${authStore.token}`;
    }

    const res = await fetch(url, { ...options, headers });
    const data = await res.json().catch(() => ({}));

    if (res.status === 401) {
        clearSession();
    }

    if (!res.ok) {
        let msg = data.message || 'Request failed.';
        if (data.errors) {
            const firstKey = Object.keys(data.errors)[0];
            if (firstKey && data.errors[firstKey]?.[0]) {
                msg = data.errors[firstKey][0];
            }
        }
        const err = new Error(msg);
        err.status = res.status;
        err.payload = data;
        throw err;
    }

    return data;
}

export function formatMoney(val) {
    const num = Number(val || 0);
    if (num === 0) return 'FREE';
    return 'PKR ' + num.toLocaleString('en-PK', { maximumFractionDigits: 0 });
}

export function formatDate(iso) {
    if (!iso) return '';
    return new Date(iso).toLocaleDateString('en-US', {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
}

export function formatTime(iso) {
    if (!iso) return '';
    return new Date(iso).toLocaleTimeString('en-US', {
        hour: 'numeric',
        minute: '2-digit',
    });
}

export const FALLBACK_IMAGES = [
    'https://images.unsplash.com/photo-1540575467063-178a50c2df87?auto=format&fit=crop&w=1000&q=80',
    'https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1000&q=80',
    'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=1000&q=80',
    'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1000&q=80',
    'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1000&q=80',
    'https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1000&q=80',
];

export function eventCover(ev, idx = 0) {
    return ev?.image_url || FALLBACK_IMAGES[((ev?.id || idx) % FALLBACK_IMAGES.length)];
}
