<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Attendee Wallet Hero Header -->
        <div class="bg-editorial-dark text-paper rounded-3xl p-6 sm:p-9 mb-8 border border-white/10 shadow-xl">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 font-mono text-[10px] uppercase tracking-widest text-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Digital Pass Wallet
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-white tracking-tight">
                        {{ firstName }}'s Event Passes
                    </h1>
                    <p class="text-sm text-neutral-300 max-w-xl">
                        Present your scannable QR pass at the venue entrance, export event dates to your calendar, or download official PDF tickets.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <RouterLink to="/host-event" class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/20 text-paper font-display font-bold text-xs transition">
                        + Host an Event
                    </RouterLink>
                    <RouterLink to="/" class="px-5 py-2.5 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-xs transition shadow-lg shadow-vermilion/25">
                        Discover Events →
                    </RouterLink>
                </div>
            </div>

            <!-- KPI Cards Inside Dark Wallet Banner -->
            <div class="grid grid-cols-3 gap-3 sm:gap-4 mt-7 pt-6 border-t border-white/10">
                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">Total Bookings</div>
                    <div class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">{{ bookingMeta.total }}</div>
                </div>
                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">Ready for Entry</div>
                    <div class="font-display text-2xl sm:text-3xl font-bold text-emerald-400 mt-1">{{ activePassCount }}</div>
                </div>
                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">My Waitlist</div>
                    <div class="font-display text-2xl sm:text-3xl font-bold text-amber-300 mt-1">{{ waitlistMeta.total }}</div>
                </div>
            </div>
        </div>

        <!-- Wallet Segmented Filter Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3 mb-7">
            <div class="inline-flex items-center bg-ivory border border-line rounded-full p-1 shadow-2xs">
                <button
                    v-for="tab in tabs"
                    :key="tab.id"
                    type="button"
                    @click="activeTab = tab.id"
                    :class="[
                        'px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer flex items-center gap-1.5',
                        activeTab === tab.id ? 'bg-ink text-paper shadow-xs' : 'text-graphite hover:text-ink',
                    ]"
                >
                    <span>{{ tab.label }}</span>
                    <span v-if="tab.id === 'waitlist' && waitlistMeta.total > 0" class="px-1.5 py-0.5 rounded-full bg-vermilion text-white font-mono text-[10px] leading-none">
                        {{ waitlistMeta.total }}
                    </span>
                </button>
            </div>

            <div v-if="activeTab !== 'waitlist'" class="font-mono text-xs text-graphite">
                Tap any QR code for full-brightness gate scan mode
            </div>
        </div>

        <!-- WAITLIST TAB -->
        <section v-if="activeTab === 'waitlist'">
            <div v-if="!waitlist.length" class="card-elevated rounded-3xl p-16 text-center">
                <div class="w-12 h-12 rounded-2xl bg-paper border border-line mx-auto flex items-center justify-center mb-4 text-graphite">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h2 class="font-display text-xl font-bold text-ink mb-1">No active waitlist requests</h2>
                <p class="text-sm text-graphite max-w-md mx-auto">When an event tier sells out, join its automatic waitlist and we will email you as soon as a seat opens up.</p>
            </div>

            <div v-else class="space-y-3.5">
                <div
                    v-for="w in waitlist"
                    :key="w.id"
                    class="card-elevated rounded-3xl p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4"
                >
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span
                                :class="[
                                    'px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold uppercase',
                                    w.status === 'offered' ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900',
                                ]"
                            >
                                {{ w.status === 'offered' ? '★ SEAT AVAILABLE NOW' : 'WAITING FOR CANCELLATION' }}
                            </span>
                            <span class="font-mono text-xs text-graphite">{{ formatDate(w.ticket_type?.event?.starts_at) }}</span>
                        </div>
                        <div class="font-display font-bold text-xl text-ink">{{ w.ticket_type?.event?.title }}</div>
                        <div class="text-xs text-graphite">
                            Tier: <strong class="text-ink">{{ w.ticket_type?.name }}</strong> • {{ w.quantity }} seat(s) requested
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <RouterLink
                            v-if="w.status === 'offered' && w.ticket_type?.event?.id"
                            :to="`/events/${w.ticket_type.event.id}`"
                            class="px-5 py-2.5 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-xs shadow-sm transition"
                        >
                            Claim Your Seat →
                        </RouterLink>
                        <button
                            type="button"
                            @click="leaveWaitlist(w.id)"
                            class="px-4 py-2 rounded-full border border-line bg-paper hover:bg-sand text-xs font-bold text-ink cursor-pointer"
                        >
                            Remove
                        </button>
                    </div>
                </div>
                <PaginationBar :meta="waitlistMeta" label="waitlist entries" @change="loadWaitlist" />
            </div>
        </section>

        <!-- PASSES / BOOKINGS TABS -->
        <section v-else>
            <div v-if="loading" class="space-y-5">
                <div v-for="n in 2" :key="n" class="card-elevated rounded-3xl h-64 animate-pulse"></div>
            </div>

            <div v-else-if="!displayedBookings.length" class="card-elevated rounded-3xl p-16 text-center">
                <div class="w-12 h-12 rounded-2xl bg-paper border border-line mx-auto flex items-center justify-center mb-4 text-graphite">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <h2 class="font-display text-2xl font-bold text-ink mb-2">
                    {{ activeTab === 'refunded' ? 'No refunded orders' : 'No passes found' }}
                </h2>
                <p class="text-sm text-graphite mb-6 max-w-md mx-auto">
                    Explore upcoming conferences, concerts, and workshops to add verified QR passes to your wallet.
                </p>
                <RouterLink to="/" class="inline-block px-6 py-3 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-xs shadow-sm">
                    Browse Live Events →
                </RouterLink>
            </div>

            <!-- Perforated Boarding Pass Cards with Event Cover Banner -->
            <div v-else class="space-y-6">
                <article
                    v-for="(b, bIdx) in displayedBookings"
                    :key="b.id"
                    class="card-elevated rounded-3xl overflow-hidden grid md:grid-cols-12"
                >
                    <!-- Left Event & Order Stub -->
                    <div class="md:col-span-5 flex flex-col justify-between bg-ivory">
                        <div>
                            <!-- Visual Event Cover Strip -->
                            <div class="relative h-36 bg-ink overflow-hidden">
                                <img
                                    :src="eventCover(b.ticket_type?.event, bIdx)"
                                    :alt="b.ticket_type?.event?.title"
                                    class="w-full h-full object-cover opacity-85"
                                >
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

                                <div class="absolute top-3.5 left-4 right-4 flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span
                                            :class="[
                                                'px-2.5 py-1 rounded-full font-mono text-[10px] font-bold uppercase backdrop-blur-md',
                                                b.status === 'refunded'
                                                    ? 'bg-rose-500/90 text-white'
                                                    : 'bg-ivory/95 text-ink',
                                            ]"
                                        >
                                            {{ b.status === 'refunded' ? 'REFUNDED' : `ORDER #SP-${String(b.id).padStart(4, '0')}` }}
                                        </span>
                                        <span v-if="b.payment_intent_id && b.status !== 'refunded'" class="px-2.5 py-1 rounded-full bg-emerald-500/90 text-white font-mono text-[10px] font-bold">
                                            PAID
                                        </span>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-black/60 backdrop-blur-md text-white font-mono text-xs font-bold">
                                        {{ formatMoney(b.total_amount) }}
                                    </span>
                                </div>

                                <div class="absolute bottom-3 left-4 right-4 text-white">
                                    <div class="font-mono text-[10px] uppercase tracking-wider text-amber-300">
                                        {{ b.ticket_type?.event?.category || 'Live Event' }}
                                    </div>
                                    <h2 class="font-display text-xl font-bold leading-tight truncate">
                                        {{ b.ticket_type?.event?.title || 'Live Event' }}
                                    </h2>
                                </div>
                            </div>

                            <div class="p-5 sm:p-6 space-y-4">
                                <p class="text-xs text-graphite flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-vermilion shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ b.ticket_type?.event?.venue }}<template v-if="b.ticket_type?.event?.city">, {{ b.ticket_type.event.city }}</template></span>
                                </p>

                                <div class="grid grid-cols-2 gap-3 p-3.5 rounded-2xl bg-paper border border-line text-xs">
                                    <div>
                                        <span class="font-mono text-[10px] uppercase text-graphite block">Date &amp; Time</span>
                                        <span class="font-bold text-ink block mt-0.5">{{ formatDate(b.ticket_type?.event?.starts_at) }}</span>
                                        <span class="font-mono text-[11px] text-graphite">{{ formatTime(b.ticket_type?.event?.starts_at) }}</span>
                                    </div>
                                    <div>
                                        <span class="font-mono text-[10px] uppercase text-graphite block">Admission Tier</span>
                                        <span class="font-bold text-vermilion block mt-0.5">{{ b.ticket_type?.name }}</span>
                                        <span class="font-mono text-[11px] text-graphite">{{ b.quantity }} {{ b.quantity === 1 ? 'Pass' : 'Passes' }}</span>
                                    </div>
                                </div>

                                <div v-if="b.promo_code" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 font-mono text-[10px] font-bold">
                                    ★ Promo {{ b.promo_code.code }} applied (−{{ formatMoney(b.discount_amount) }})
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Actions -->
                        <div class="px-5 sm:px-6 pb-5 pt-3 border-t border-line flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-3">
                                <RouterLink v-if="b.ticket_type?.event?.id" :to="`/events/${b.ticket_type.event.id}`" class="text-xs font-bold text-graphite hover:text-ink">
                                    Event →
                                </RouterLink>
                                <button
                                    v-if="b.ticket_type?.event && b.status !== 'refunded'"
                                    type="button"
                                    @click="downloadIcs(b.ticket_type.event)"
                                    class="text-xs font-bold text-graphite hover:text-vermilion cursor-pointer"
                                >
                                    + Calendar
                                </button>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <button
                                    v-if="canRefund(b)"
                                    type="button"
                                    @click="askRefund(b)"
                                    class="px-3 py-1.5 rounded-full border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 font-display font-bold text-xs transition cursor-pointer"
                                >
                                    Refund
                                </button>
                                <button
                                    v-if="canCancel(b)"
                                    type="button"
                                    @click="askDelete(b)"
                                    class="px-3 py-1.5 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-display font-bold text-xs transition cursor-pointer"
                                >
                                    Cancel
                                </button>
                                <button
                                    v-if="b.status !== 'refunded'"
                                    type="button"
                                    @click="downloadPdf(b.id)"
                                    class="px-4 py-2 rounded-full bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition cursor-pointer shadow-2xs flex items-center gap-1.5"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M5 20h14"/></svg>
                                    <span>PDF Ticket</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Right Perforated Individual QR Boarding Stubs -->
                    <div class="md:col-span-7 ticket-perf bg-paper/60 p-5 sm:p-6">
                        <template v-if="b.status === 'refunded'">
                            <div class="h-full flex flex-col items-center justify-center text-center py-10">
                                <span class="px-3.5 py-1 rounded-full bg-rose-100 text-rose-800 font-mono text-xs font-bold mb-2">PASSES VOIDED &amp; REFUNDED</span>
                                <p class="text-xs text-graphite max-w-xs leading-relaxed">
                                    Seats have been released back to the event inventory<template v-if="b.refund_id"> (Ref: <span class="font-mono">{{ b.refund_id }}</span>)</template>.
                                </p>
                            </div>
                        </template>
                        <template v-else>
                            <div class="flex items-center justify-between mb-3.5">
                                <span class="font-mono text-[11px] uppercase tracking-wider text-graphite font-bold">
                                    Scannable Gate Passes ({{ (b.tickets || []).length }})
                                </span>
                                <span class="font-mono text-[10px] text-vermilion font-semibold">Click QR to enlarge</span>
                            </div>

                            <div class="grid sm:grid-cols-2 gap-4">
                                <div
                                    v-for="(tk, idx) in (b.tickets || [])"
                                    :key="tk.id"
                                    class="bg-ivory border border-line hover:border-ink rounded-2xl overflow-hidden flex flex-col justify-between transition shadow-2xs"
                                >
                                    <!-- Stub Top Strip -->
                                    <div class="px-4 py-2.5 bg-ink text-paper flex items-center justify-between">
                                        <span class="font-mono text-[10px] font-bold tracking-wider">
                                            PASS {{ String(idx + 1).padStart(2, '0') }} / {{ String((b.tickets || []).length).padStart(2, '0') }}
                                        </span>
                                        <span
                                            :class="[
                                                'px-2 py-0.5 rounded-full font-mono text-[9px] font-bold',
                                                tk.checked_in_at ? 'bg-white/15 text-neutral-300' : 'bg-emerald-400/20 text-emerald-300',
                                            ]"
                                        >
                                            {{ tk.checked_in_at ? 'CHECKED IN' : 'VALID ENTRY' }}
                                        </span>
                                    </div>

                                    <!-- QR Code Center -->
                                    <div class="p-4 flex flex-col items-center text-center">
                                        <button
                                            type="button"
                                            @click="zoomedPass = { ticket: tk, booking: b, index: idx + 1 }"
                                            class="cursor-pointer group relative"
                                        >
                                            <img :src="`/api/tickets/${tk.token}/qr`" alt="Ticket QR" class="w-36 h-36 rounded-xl border border-line p-2 bg-white group-hover:scale-105 transition">
                                        </button>

                                        <div class="text-xs font-bold text-ink mt-2.5">{{ authStore.user?.name || 'Attendee' }}</div>
                                        <div class="font-mono text-[10px] text-graphite">{{ b.ticket_type?.name }}</div>

                                        <button
                                            type="button"
                                            @click="copyUuid(tk.token)"
                                            class="mt-3 w-full px-3 py-1.5 rounded-xl bg-paper hover:bg-sand border border-line font-mono text-[10px] text-ink truncate cursor-pointer transition"
                                            title="Click to copy Pass ID"
                                        >
                                            {{ copiedToken === tk.token ? '✓ COPIED PASS ID' : tk.token }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </article>

                <PaginationBar :meta="bookingMeta" label="orders" @change="loadBookings" />
            </div>
        </section>

        <!-- Full-Screen High-Contrast Gate QR Lightbox -->
        <div v-if="zoomedPass" @click="zoomedPass = null" class="fixed inset-0 z-50 bg-ink/85 backdrop-blur-md flex items-center justify-center p-4">
            <div @click.stop class="bg-white text-ink rounded-3xl max-w-sm w-full overflow-hidden shadow-2xl text-center">
                <div class="bg-ink text-paper px-6 py-4 flex items-center justify-between">
                    <span class="font-mono text-[11px] uppercase tracking-widest text-amber-300 font-bold">STAGEPASS GATE PASS</span>
                    <button type="button" @click="zoomedPass = null" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold cursor-pointer">&times;</button>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <h3 class="font-display text-xl font-bold text-ink leading-snug">{{ zoomedPass.booking.ticket_type?.event?.title }}</h3>
                        <p class="text-xs text-graphite mt-1">
                            {{ zoomedPass.booking.ticket_type?.name }} • Pass #{{ zoomedPass.index }} • {{ authStore.user?.name }}
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl border-2 border-ink bg-white inline-block mx-auto shadow-inner">
                        <img :src="`/api/tickets/${zoomedPass.ticket.token}/qr`" alt="Gate QR" class="w-56 h-56">
                    </div>

                    <div class="font-mono text-[11px] bg-paper border border-line rounded-xl p-2.5 break-all text-graphite">
                        {{ zoomedPass.ticket.token }}
                    </div>

                    <button type="button" @click="copyUuid(zoomedPass.ticket.token)" class="w-full py-3.5 rounded-2xl bg-ink hover:bg-vermilion text-white font-display font-bold text-xs transition cursor-pointer">
                        {{ copiedToken === zoomedPass.ticket.token ? '✓ Pass ID Copied!' : 'Copy Gate Pass ID' }}
                    </button>
                </div>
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
import { api, authStore, eventCover, formatDate, formatMoney, formatTime, notify } from '../services/api';

const route = useRoute();
const router = useRouter();

const tabs = [
    { id: 'all', label: 'All Passes' },
    { id: 'active', label: 'Active' },
    { id: 'refunded', label: 'Refunded' },
    { id: 'waitlist', label: 'My Waitlist' },
];

const activeTab = ref('all');
const bookings = ref([]);
const bookingMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });
const waitlist = ref([]);
const waitlistMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });
const loading = ref(true);
const zoomedPass = ref(null);
const copiedToken = ref('');

const confirmState = reactive({
    open: false,
    title: '',
    message: '',
    label: '',
    danger: true,
    onConfirm: null,
});

const firstName = computed(() => (authStore.user?.name || 'Attendee').split(' ')[0]);
const allTickets = computed(() => bookings.value.flatMap(b => b.tickets || []));
const activePassCount = computed(() => allTickets.value.filter(t => !t.checked_in_at).length);

const displayedBookings = computed(() => {
    if (activeTab.value === 'active') return bookings.value.filter(b => b.status !== 'refunded');
    if (activeTab.value === 'refunded') return bookings.value.filter(b => b.status === 'refunded');
    return bookings.value;
});

function canCancel(booking) {
    return !(booking.tickets || []).some(t => Boolean(t.checked_in_at));
}

function canRefund(booking) {
    return booking.status === 'confirmed' && !(booking.tickets || []).some(t => Boolean(t.checked_in_at));
}

function askRefund(booking) {
    confirmState.title = `Refund Order #SP-${String(booking.id).padStart(4, '0')}?`;
    confirmState.message = 'Your passes will be voided, your payment refunded, and the seats offered to waitlisted guests.';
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
    copiedToken.value = uuid;
    notify('Gate Pass ID copied to clipboard.');
    setTimeout(() => {
        if (copiedToken.value === uuid) copiedToken.value = '';
    }, 2200);
}

function downloadIcs(ev) {
    const fmt = iso => new Date(iso).toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
    const ics = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//StagePass//Pass Wallet//EN',
        'BEGIN:VEVENT',
        `UID:event-${ev.id}@stagepass.pk`,
        `DTSTAMP:${fmt(new Date().toISOString())}`,
        `DTSTART:${fmt(ev.starts_at)}`,
        `DTEND:${fmt(ev.ends_at || ev.starts_at)}`,
        `SUMMARY:${ev.title}`,
        `LOCATION:${ev.venue}${ev.city ? ', ' + ev.city : ''}`,
        'END:VEVENT',
        'END:VCALENDAR',
    ].join('\r\n');
    const url = URL.createObjectURL(new Blob([ics], { type: 'text/calendar;charset=utf-8' }));
    const a = document.createElement('a');
    a.href = url;
    a.download = `stagepass-event-${ev.id}.ics`;
    a.click();
    URL.revokeObjectURL(url);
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
            notify('Stripe payment confirmed! Your QR passes are ready.');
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
