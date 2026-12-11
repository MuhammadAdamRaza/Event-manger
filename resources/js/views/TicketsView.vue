<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <div class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold">Attendee Passport</div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink mt-1">My Digital Passes</h1>
                <p class="text-sm text-graphite mt-1">Tap any QR code to open full-screen gate display, download printable PDFs, or manage refunds.</p>
            </div>
            <RouterLink to="/" class="px-5 py-2.5 rounded-full bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition shadow-xs">
                Explore Schedule →
            </RouterLink>
        </div>

        <!-- Summary Strip -->
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="card-elevated rounded-2xl p-5">
                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Total Orders</div>
                <div class="font-display text-3xl font-bold text-ink mt-1">{{ bookingMeta.total }}</div>
            </div>
            <div class="card-elevated rounded-2xl p-5">
                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Active Gate Passes</div>
                <div class="font-display text-3xl font-bold text-forest mt-1">{{ activePassCount }}</div>
            </div>
            <div class="card-elevated rounded-2xl p-5">
                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Waitlist Queue</div>
                <div class="font-display text-3xl font-bold text-ink mt-1">{{ waitlistMeta.total }}</div>
            </div>
        </div>

        <!-- Skeleton Loader -->
        <div v-if="loading" class="space-y-5">
            <div v-for="n in 2" :key="n" class="card-elevated rounded-3xl h-64 animate-pulse"></div>
        </div>

        <div v-else-if="!bookings.length" class="card-elevated rounded-3xl p-16 text-center">
            <div class="w-12 h-12 rounded-2xl bg-paper border border-line mx-auto flex items-center justify-center mb-4 text-graphite">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
            </div>
            <h2 class="font-display text-2xl font-bold text-ink mb-2">Your pass wallet is empty</h2>
            <p class="text-sm text-graphite mb-6 max-w-md mx-auto">Reserve tickets to upcoming conferences, concerts, and workshops to see your digital QR passes here.</p>
            <RouterLink to="/" class="inline-block px-6 py-3 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-xs shadow-sm">
                Browse Live Events →
            </RouterLink>
        </div>

        <!-- Perforated Boarding Pass Cards -->
        <div v-else class="space-y-6">
            <div
                v-for="b in bookings"
                :key="b.id"
                class="card-elevated rounded-3xl overflow-hidden grid md:grid-cols-12"
            >
                <!-- Left Booking Summary -->
                <div class="md:col-span-5 p-6 flex flex-col justify-between bg-ivory">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span
                                    :class="[
                                        'px-2.5 py-1 rounded-full border font-mono text-[10px] font-bold uppercase',
                                        b.status === 'refunded'
                                            ? 'bg-rose-50 border-rose-200 text-rose-800'
                                            : 'bg-emerald-50 border-emerald-200 text-emerald-800',
                                    ]"
                                >
                                    {{ b.status === 'refunded' ? 'REFUNDED' : `ORDER #SP-${String(b.id).padStart(4, '0')}` }}
                                </span>
                                <span v-if="b.payment_intent_id && b.status !== 'refunded'" class="px-2.5 py-1 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-800 font-mono text-[10px] font-bold">
                                    STRIPE VERIFIED
                                </span>
                                <span v-if="b.promo_code" class="px-2 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-900 font-mono text-[10px] font-bold">
                                    {{ b.promo_code.code }}
                                </span>
                            </div>
                            <span class="font-mono text-sm font-bold text-ink">{{ formatMoney(b.total_amount) }}</span>
                        </div>

                        <h2 class="font-display text-2xl font-bold text-ink mb-1 leading-snug">
                            {{ b.ticket_type?.event?.title || 'Live Event' }}
                        </h2>
                        <p class="text-xs text-graphite mb-4">
                            {{ b.ticket_type?.event?.venue }}<template v-if="b.ticket_type?.event?.city">, {{ b.ticket_type.event.city }}</template>
                        </p>

                        <div class="grid grid-cols-2 gap-3 p-3.5 rounded-2xl bg-paper border border-line text-xs">
                            <div>
                                <span class="font-mono text-[10px] uppercase text-graphite block">Event Date</span>
                                <span class="font-bold text-ink">{{ formatDate(b.ticket_type?.event?.starts_at) }}</span>
                            </div>
                            <div>
                                <span class="font-mono text-[10px] uppercase text-graphite block">Pass Tier</span>
                                <span class="font-bold text-vermilion">{{ b.ticket_type?.name }} × {{ b.quantity }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 mt-5 border-t border-line flex flex-wrap items-center justify-between gap-2">
                        <RouterLink v-if="b.ticket_type?.event?.id" :to="`/events/${b.ticket_type.event.id}`" class="text-xs font-bold text-graphite hover:text-ink">
                            Event Page →
                        </RouterLink>
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                v-if="canRefund(b)"
                                type="button"
                                @click="askRefund(b)"
                                class="px-3.5 py-2 rounded-full border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 font-display font-bold text-xs transition cursor-pointer"
                            >
                                Refund
                            </button>
                            <button
                                v-if="canCancel(b)"
                                type="button"
                                @click="askDelete(b)"
                                class="px-3.5 py-2 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-display font-bold text-xs transition cursor-pointer"
                            >
                                Cancel
                            </button>
                            <button
                                v-if="b.status !== 'refunded'"
                                type="button"
                                @click="downloadPdf(b.id)"
                                class="px-4 py-2 rounded-full bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition cursor-pointer shadow-2xs"
                            >
                                Official PDF ↓
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Perforated Individual QR Passes -->
                <div class="md:col-span-7 ticket-perf bg-paper/55 p-6">
                    <template v-if="b.status === 'refunded'">
                        <div class="h-full flex flex-col items-center justify-center text-center py-8">
                            <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 font-mono text-xs font-bold mb-2">PASSES VOIDED &amp; REFUNDED</span>
                            <p class="text-xs text-graphite max-w-xs">
                                Seats were released back to the event inventory<template v-if="b.refund_id"> (Ref: <span class="font-mono">{{ b.refund_id }}</span>)</template>.
                            </p>
                        </div>
                    </template>
                    <template v-else>
                        <div class="flex items-center justify-between mb-3">
                            <span class="font-mono text-[11px] uppercase tracking-wider text-graphite font-semibold">
                                Gate Entry Passes ({{ (b.tickets || []).length }})
                            </span>
                            <span class="font-mono text-[10px] text-graphite">Click QR to enlarge</span>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-3.5">
                            <div
                                v-for="(tk, idx) in (b.tickets || [])"
                                :key="tk.id"
                                class="bg-ivory border border-line hover:border-ink rounded-2xl p-4 flex flex-col items-center text-center transition shadow-2xs"
                            >
                                <div class="w-full flex items-center justify-between mb-2">
                                    <span class="font-mono text-[10px] font-bold text-graphite">PASS #{{ idx + 1 }}</span>
                                    <span
                                        :class="[
                                            'px-2 py-0.5 rounded-full font-mono text-[10px] font-bold',
                                            tk.checked_in_at ? 'bg-sand text-graphite' : 'bg-emerald-100 text-emerald-900',
                                        ]"
                                    >
                                        {{ tk.checked_in_at ? 'CHECKED IN' : 'VALID ENTRY' }}
                                    </span>
                                </div>

                                <button type="button" @click="zoomedPass = { ticket: tk, booking: b, index: idx + 1 }" class="cursor-pointer group">
                                    <img :src="`/api/tickets/${tk.token}/qr`" alt="Ticket QR" class="w-32 h-32 my-1.5 rounded-xl border border-line p-1.5 bg-white group-hover:scale-105 transition">
                                </button>

                                <button
                                    type="button"
                                    @click="copyUuid(tk.token)"
                                    class="mt-1 px-2.5 py-1 rounded-lg bg-paper hover:bg-sand border border-line font-mono text-[10px] text-ink truncate max-w-full cursor-pointer"
                                    title="Click to copy ticket UUID"
                                >
                                    {{ tk.token }}
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <PaginationBar :meta="bookingMeta" label="orders" @change="loadBookings" />
        </div>

        <!-- Waitlist Section -->
        <section v-if="waitlist.length" class="mt-14">
            <h2 class="font-display text-2xl font-bold text-ink mb-4">My Waitlist Queue ({{ waitlistMeta.total }})</h2>
            <div class="space-y-3">
                <div
                    v-for="w in waitlist"
                    :key="w.id"
                    class="card-elevated rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4"
                >
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span
                                :class="[
                                    'px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold uppercase',
                                    w.status === 'offered' ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900',
                                ]"
                            >
                                {{ w.status === 'offered' ? 'SEAT OFFERED!' : w.status }}
                            </span>
                            <span class="font-mono text-xs text-graphite">{{ formatDate(w.ticket_type?.event?.starts_at) }}</span>
                        </div>
                        <div class="font-display font-bold text-lg text-ink">{{ w.ticket_type?.event?.title }}</div>
                        <div class="text-xs text-graphite">{{ w.ticket_type?.name }} • Requested: {{ w.quantity }} seat(s)</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <RouterLink
                            v-if="w.status === 'offered' && w.ticket_type?.event?.id"
                            :to="`/events/${w.ticket_type.event.id}`"
                            class="px-4 py-2 rounded-full bg-vermilion text-white font-display font-bold text-xs"
                        >
                            Claim Seat →
                        </RouterLink>
                        <button
                            type="button"
                            @click="leaveWaitlist(w.id)"
                            class="px-3.5 py-2 rounded-full border border-line bg-paper hover:bg-sand text-xs font-bold text-ink cursor-pointer"
                        >
                            Leave
                        </button>
                    </div>
                </div>
            </div>
            <PaginationBar :meta="waitlistMeta" label="waitlist entries" @change="loadWaitlist" />
        </section>

        <!-- Full-Screen High-Contrast Gate QR Pass Modal -->
        <div v-if="zoomedPass" @click="zoomedPass = null" class="fixed inset-0 z-50 bg-ink/80 backdrop-blur-md flex items-center justify-center p-4">
            <div @click.stop class="bg-white text-ink rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center space-y-4">
                <div class="flex items-center justify-between">
                    <span class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold">STAGEPASS GATE ENTRY</span>
                    <button type="button" @click="zoomedPass = null" class="w-8 h-8 rounded-full bg-paper font-bold cursor-pointer">&times;</button>
                </div>
                <div>
                    <h3 class="font-display text-xl font-bold text-ink">{{ zoomedPass.booking.ticket_type?.event?.title }}</h3>
                    <p class="text-xs text-graphite mt-0.5">{{ zoomedPass.booking.ticket_type?.name }} • Pass #{{ zoomedPass.index }}</p>
                </div>
                <div class="p-4 rounded-2xl border-2 border-ink bg-white inline-block mx-auto">
                    <img :src="`/api/tickets/${zoomedPass.ticket.token}/qr`" alt="Gate QR" class="w-56 h-56">
                </div>
                <div class="font-mono text-[11px] bg-paper border border-line rounded-xl p-2.5 break-all">
                    {{ zoomedPass.ticket.token }}
                </div>
                <button type="button" @click="copyUuid(zoomedPass.ticket.token)" class="w-full py-3 rounded-2xl bg-ink hover:bg-vermilion text-white font-display font-bold text-xs transition cursor-pointer">
                    Copy Gate UUID Token
                </button>
            </div>
        </div>

        <!-- Custom Confirmation Modal -->
        <ConfirmModal
            :open="confirmState.open"
            :title="confirmState.title"
            :message="confirmState.message"
            :confirm-label="confirmState.label"
            :danger="confirmState.danger"
            @cancel="confirmState.open = false"
            @confirm="runConfirmedAction"
        />
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import ConfirmModal from '../components/ConfirmModal.vue';
import PaginationBar from '../components/PaginationBar.vue';
import { api, authStore, formatDate, formatMoney, notify } from '../services/api';

const route = useRoute();
const router = useRouter();
const bookings = ref([]);
const bookingMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });
const waitlist = ref([]);
const waitlistMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });
const loading = ref(true);
const zoomedPass = ref(null);

const confirmState = reactive({
    open: false,
    title: '',
    message: '',
    label: '',
    danger: true,
    onConfirm: null,
});

const allTickets = computed(() => bookings.value.flatMap(b => b.tickets || []));
const activePassCount = computed(() => allTickets.value.filter(t => !t.checked_in_at).length);

function canCancel(booking) {
    return !(booking.tickets || []).some(t => Boolean(t.checked_in_at));
}

function canRefund(booking) {
    return booking.status === 'confirmed' && !(booking.tickets || []).some(t => Boolean(t.checked_in_at));
}

function askRefund(booking) {
    confirmState.title = `Refund Order #SP-${String(booking.id).padStart(4, '0')}?`;
    confirmState.message = 'Your passes will be voided, your payment refunded, and the seats offered to the waitlist.';
    confirmState.label = 'Issue Refund';
    confirmState.danger = false;
    confirmState.onConfirm = async () => {
        const res = await api(`/api/bookings/${booking.id}/refund`, { method: 'POST' });
        notify(res.message || 'Booking refunded.');
        await loadBookings(bookingMeta.value.current_page);
    };
    confirmState.open = true;
}

function askDelete(booking) {
    confirmState.title = `Cancel Order #SP-${String(booking.id).padStart(4, '0')}?`;
    confirmState.message = 'This booking will be permanently removed and your seats released back to inventory.';
    confirmState.label = 'Cancel Order';
    confirmState.danger = true;
    confirmState.onConfirm = async () => {
        const res = await api(`/api/bookings/${booking.id}`, { method: 'DELETE' });
        notify(res.message || 'Booking cancelled and seats released.');
        await loadBookings(bookingMeta.value.current_page);
    };
    confirmState.open = true;
}

async function runConfirmedAction() {
    const fn = confirmState.onConfirm;
    confirmState.open = false;
    if (!fn) return;
    try {
        await fn();
    } catch (err) {
        notify(err.message, 'error');
    }
}

async function leaveWaitlist(id) {
    try {
        await api(`/api/waitlist/${id}`, { method: 'DELETE' });
        notify('Removed from waitlist.');
        await loadWaitlist(waitlistMeta.value.current_page);
    } catch (err) {
        notify(err.message, 'error');
    }
}

function copyUuid(uuid) {
    navigator.clipboard.writeText(uuid);
    notify('Ticket UUID copied to clipboard.');
}

async function downloadPdf(bookingId) {
    const res = await fetch(`/api/bookings/${bookingId}/pdf`, {
        headers: { Authorization: `Bearer ${authStore.token}` },
    });
    if (!res.ok) return notify('Could not download PDF.', 'error');
    const url = URL.createObjectURL(await res.blob());
    const a = document.createElement('a');
    a.href = url;
    a.download = `stagepass-booking-${bookingId}.pdf`;
    a.click();
    URL.revokeObjectURL(url);
}

async function loadBookings(page = 1) {
    const res = await api(`/api/bookings?page=${page}&per_page=5`);
    bookings.value = res.data || [];
    bookingMeta.value = {
        current_page: res.current_page || 1,
        last_page: res.last_page || 1,
        total: res.total || 0,
        from: res.from || 0,
        to: res.to || 0,
    };
}

async function loadWaitlist(page = 1) {
    const res = await api(`/api/waitlist?page=${page}&per_page=5`);
    waitlist.value = res.data || [];
    waitlistMeta.value = {
        current_page: res.current_page || 1,
        last_page: res.last_page || 1,
        total: res.total || 0,
        from: res.from || 0,
        to: res.to || 0,
    };
}

onMounted(async () => {
    try {
        if (route.query.checkout === 'success' && route.query.session_id && route.query.ticket_type_id) {
            await api('/api/bookings', {
                method: 'POST',
                body: JSON.stringify({
                    ticket_type_id: Number(route.query.ticket_type_id),
                    quantity: Number(route.query.quantity || 1),
                    promo_code: route.query.promo_code ? String(route.query.promo_code) : null,
                    payment_intent_id: String(route.query.session_id),
                    stripe_session_id: String(route.query.session_id),
                }),
            });
            notify('Stripe payment successful! Your QR passes are ready.');
            router.replace({ path: '/tickets' });
        }

        await Promise.all([loadBookings(1), loadWaitlist(1)]);
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        loading.value = false;
    }
});
</script>
