<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <!-- Breadcrumb & Quick Actions -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <nav class="flex items-center gap-2 font-mono text-xs text-graphite">
                <RouterLink to="/" class="hover:text-vermilion font-bold">← Schedule</RouterLink>
                <span>/</span>
                <span>{{ event?.category || 'Experience' }}</span>
                <span>/</span>
                <span class="text-ink font-semibold truncate max-w-[220px] sm:max-w-md">{{ event?.title || 'Loading...' }}</span>
            </nav>

            <div v-if="event" class="flex items-center gap-2">
                <button type="button" @click="downloadIcs" class="px-3.5 py-1.5 rounded-full border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink transition cursor-pointer">
                    + Add to Calendar
                </button>
                <button type="button" @click="copyShareLink" class="px-3.5 py-1.5 rounded-full border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink transition cursor-pointer">
                    Share Link
                </button>
            </div>
        </div>

        <!-- Skeleton Loader -->
        <div v-if="loading" class="grid lg:grid-cols-12 gap-8 animate-pulse">
            <div class="lg:col-span-7 space-y-6">
                <div class="h-80 sm:h-96 rounded-3xl bg-sand"></div>
                <div class="h-10 w-3/4 rounded-xl bg-sand"></div>
                <div class="h-44 rounded-3xl bg-sand"></div>
            </div>
            <div class="lg:col-span-5 h-96 rounded-3xl bg-sand"></div>
        </div>

        <div v-else-if="event" class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <!-- Left Editorial Story -->
            <div class="lg:col-span-7 space-y-7">
                <div class="rounded-3xl overflow-hidden border border-line bg-ink relative h-72 sm:h-[400px] shadow-md">
                    <img :src="eventCover(event, 0)" :alt="event.title" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-transparent to-transparent"></div>
                    <div class="absolute top-4 left-4 flex items-center gap-2">
                        <span class="px-3.5 py-1.5 rounded-full bg-ivory/95 backdrop-blur text-ink font-mono text-xs font-bold border border-line shadow-sm">
                            {{ event.category || 'Live Experience' }}
                        </span>
                        <span v-if="daysUntilLabel" class="px-3 py-1.5 rounded-full bg-ink/85 backdrop-blur text-amber-300 font-mono text-xs font-bold border border-white/15">
                            {{ daysUntilLabel }}
                        </span>
                    </div>
                </div>

                <div>
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-[44px] font-bold text-ink leading-[1.1] mb-6">
                        {{ event.title }}
                    </h1>

                    <div class="grid sm:grid-cols-2 gap-4 mb-7">
                        <div class="card-elevated rounded-2xl p-4 flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-vermilion-soft text-vermilion flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Date &amp; Time</div>
                                <div class="font-display font-bold text-sm text-ink mt-0.5">{{ formatDate(event.starts_at) }}</div>
                                <div class="font-mono text-xs text-graphite">{{ formatTime(event.starts_at) }} – {{ formatTime(event.ends_at) }}</div>
                            </div>
                        </div>

                        <div class="card-elevated rounded-2xl p-4 flex items-start gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-forest-soft text-forest flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Venue Location</div>
                                <div class="font-display font-bold text-sm text-ink mt-0.5">{{ event.venue }}</div>
                                <div class="font-mono text-xs text-graphite">{{ event.city || 'Main Auditorium' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="card-elevated rounded-3xl p-6 sm:p-8 space-y-5">
                        <h2 class="font-display text-xl font-bold text-ink">Experience Overview</h2>
                        <p class="text-graphite text-sm sm:text-base leading-relaxed whitespace-pre-line">
                            {{ event.description || 'Experience an unforgettable live gathering. Every booking generates individual QR-coded digital passes and an official PDF ticket sent directly to your email.' }}
                        </p>

                        <div class="grid sm:grid-cols-3 gap-3 pt-4 border-t border-line text-xs">
                            <div class="p-3 rounded-2xl bg-paper border border-line">
                                <div class="font-bold text-ink">Instant QR Pass</div>
                                <div class="text-graphite mt-0.5">Ready in wallet &amp; PDF</div>
                            </div>
                            <div class="p-3 rounded-2xl bg-paper border border-line">
                                <div class="font-bold text-ink">Flexible Refunds</div>
                                <div class="text-graphite mt-0.5">Cancel prior to check-in</div>
                            </div>
                            <div class="p-3 rounded-2xl bg-paper border border-line">
                                <div class="font-bold text-ink">Single-Scan Lock</div>
                                <div class="text-graphite mt-0.5">Protected gate entry</div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-line flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-ink text-paper font-display font-bold flex items-center justify-center">
                                {{ event.organizer?.name?.charAt(0)?.toUpperCase() || 'O' }}
                            </div>
                            <div>
                                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Hosted &amp; Curated By</div>
                                <div class="font-display font-bold text-sm text-ink flex items-center gap-1.5">
                                    <span>{{ event.organizer?.name || 'Official StagePass Host' }}</span>
                                    <span class="inline-flex items-center justify-center w-4 h-4 rounded-full bg-emerald-100 text-emerald-800 text-[10px]">✓</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sticky Box Office Checkout -->
            <aside class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="bg-ivory border-2 border-ink rounded-3xl overflow-hidden shadow-xl">
                    <div class="bg-ink text-paper px-6 py-5 flex items-center justify-between">
                        <div>
                            <span class="font-mono text-[10px] uppercase tracking-widest text-vermilion font-bold block">Official Box Office</span>
                            <h2 class="font-display text-xl font-bold">Select Entry Passes</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-white/10 font-mono text-[10px] text-emerald-300 font-bold">VERIFIED</span>
                    </div>

                    <div class="p-6 space-y-5">
                        <div v-if="confirmedBooking" class="p-5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-950 space-y-3">
                            <div class="font-display font-bold text-lg">
                                Order #SP-{{ String(confirmedBooking.id).padStart(4, '0') }} Confirmed!
                            </div>
                            <p class="text-xs leading-relaxed">
                                Your {{ confirmedBooking.quantity }} seat(s) are reserved and your QR PDF ticket has been sent to your email.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <RouterLink to="/tickets" class="px-4 py-2 rounded-full bg-ink text-paper text-xs font-bold">
                                    Open Pass Wallet →
                                </RouterLink>
                                <button type="button" @click="downloadPdf(confirmedBooking.id)" class="px-4 py-2 rounded-full bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                                    Download PDF
                                </button>
                            </div>
                        </div>

                        <div v-if="!tiers.length" class="p-6 rounded-2xl bg-paper border border-line text-center text-sm text-graphite">
                            Ticket tiers will open soon.
                        </div>

                        <template v-else>
                            <div class="space-y-2.5">
                                <div
                                    v-for="t in tiers"
                                    :key="t.id"
                                    @click="chooseTier(t)"
                                    :class="[
                                        'p-4 rounded-2xl border-2 transition cursor-pointer',
                                        selectedTierId === t.id
                                            ? 'border-ink bg-vermilion-soft/35 shadow-xs'
                                            : 'border-line bg-paper/70 hover:border-ink/40',
                                    ]"
                                >
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <div :class="['w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0', selectedTierId === t.id ? 'border-vermilion' : 'border-graphite/50']">
                                                <span v-if="selectedTierId === t.id" class="w-2.5 h-2.5 rounded-full bg-vermilion"></span>
                                            </div>
                                            <div>
                                                <div class="font-display font-bold text-base text-ink flex items-center gap-2">
                                                    <span>{{ t.name }}</span>
                                                    <span v-if="(t.capacity - t.sold_count) > 0 && (t.capacity - t.sold_count) <= 10" class="px-2 py-0.5 rounded-full bg-vermilion-soft text-vermilion font-mono text-[9px] font-bold">
                                                        LOW STOCK
                                                    </span>
                                                </div>
                                                <div :class="['font-mono text-[11px]', (t.capacity - t.sold_count) <= 0 ? 'text-vermilion font-bold' : 'text-graphite']">
                                                    {{ (t.capacity - t.sold_count) <= 0 ? 'SOLD OUT — WAITLIST OPEN' : `${t.capacity - t.sold_count} of ${t.capacity} seats available` }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="font-mono font-bold text-base text-ink shrink-0">{{ formatMoney(t.price) }}</div>
                                    </div>
                                    <div class="mt-3 h-1 rounded-full bg-sand overflow-hidden">
                                        <div
                                            :class="['h-full rounded-full transition-all', (t.sold_count / Math.max(1, t.capacity)) > 0.8 ? 'bg-vermilion' : 'bg-ink']"
                                            :style="{ width: Math.min(100, Math.round((t.sold_count / Math.max(1, t.capacity)) * 100)) + '%' }"
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sold-Out Waitlist Mode -->
                            <div v-if="activeTier && availableSeats <= 0" class="pt-4 border-t border-line space-y-4">
                                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-950 text-xs leading-relaxed">
                                    <strong>{{ activeTier.name }}</strong> is currently at full capacity. Join the automatic waitlist to receive an instant email seat offer when a cancellation occurs.
                                </div>
                                <button
                                    type="button"
                                    :disabled="waitlistBusy"
                                    @click="joinWaitlist"
                                    class="w-full py-4 rounded-2xl bg-ink hover:bg-vermilion text-paper font-display font-bold text-sm tracking-wide transition disabled:opacity-50 cursor-pointer"
                                >
                                    {{ waitlistBusy ? 'Joining Waitlist...' : 'Join Automatic Waitlist →' }}
                                </button>
                            </div>

                            <!-- Active Checkout Mode -->
                            <div v-else-if="activeTier" class="pt-4 border-t border-line space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-display font-bold text-sm text-ink">Pass Quantity</div>
                                        <div class="font-mono text-[11px] text-graphite">Up to 10 passes per order</div>
                                    </div>
                                    <div class="inline-flex items-center bg-paper border border-line rounded-2xl p-1">
                                        <button type="button" @click="adjustQty(-1)" class="w-9 h-9 rounded-xl hover:bg-sand font-mono font-bold text-base text-ink cursor-pointer">−</button>
                                        <span class="w-10 text-center font-mono font-bold text-sm text-ink">{{ quantity }}</span>
                                        <button type="button" @click="adjustQty(1)" class="w-9 h-9 rounded-xl hover:bg-sand font-mono font-bold text-base text-ink cursor-pointer">+</button>
                                    </div>
                                </div>

                                <!-- Promo Code Box -->
                                <div v-if="subtotal > 0" class="space-y-1.5">
                                    <label class="font-mono text-[10px] uppercase tracking-wider text-graphite font-bold">Have a Promo Code?</label>
                                    <div class="flex gap-2">
                                        <input
                                            v-model="promoInput"
                                            type="text"
                                            placeholder="Enter code"
                                            class="input-pro !py-2 font-mono !text-xs uppercase"
                                        >
                                        <button
                                            v-if="!appliedPromo"
                                            type="button"
                                            :disabled="promoBusy || !promoInput.trim()"
                                            @click="applyPromo"
                                            class="px-4 py-2 rounded-xl bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition disabled:opacity-40 cursor-pointer shrink-0"
                                        >
                                            {{ promoBusy ? '...' : 'Apply' }}
                                        </button>
                                        <button
                                            v-else
                                            type="button"
                                            @click="clearPromo"
                                            class="px-4 py-2 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 font-display font-bold text-xs cursor-pointer shrink-0"
                                        >
                                            Remove
                                        </button>
                                    </div>
                                    <div v-if="appliedPromo" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-forest-soft text-forest font-mono text-[11px] font-bold">
                                        ✓ {{ appliedPromo.code }} applied — saving {{ formatMoney(discountAmount) }}
                                    </div>
                                </div>

                                <!-- Order Breakdown -->
                                <div class="bg-paper border border-line rounded-2xl p-4 space-y-2">
                                    <div class="flex justify-between text-xs text-graphite">
                                        <span>{{ activeTier.name }} × {{ quantity }}</span>
                                        <span class="font-mono">{{ formatMoney(subtotal) }}</span>
                                    </div>
                                    <div v-if="discountAmount > 0" class="flex justify-between text-xs text-forest font-semibold">
                                        <span>Discount ({{ appliedPromo?.code }})</span>
                                        <span class="font-mono">− {{ formatMoney(discountAmount) }}</span>
                                    </div>
                                    <div class="flex justify-between items-baseline pt-2.5 border-t border-line">
                                        <span class="font-display font-bold text-sm text-ink">Total Payable</span>
                                        <span class="font-mono text-xl font-bold text-ink">{{ formatMoney(finalTotal) }}</span>
                                    </div>
                                </div>

                                <button
                                    v-if="finalTotal > 0"
                                    type="button"
                                    :disabled="submitting"
                                    @click="redirectToStripeCheckout"
                                    class="w-full py-4 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm tracking-wide transition shadow-lg shadow-vermilion/20 disabled:opacity-50 cursor-pointer"
                                >
                                    {{ submitting ? 'Redirecting to Secure Checkout...' : 'Proceed to Pay →' }}
                                </button>

                                <button
                                    v-else
                                    type="button"
                                    :disabled="submitting"
                                    @click="submitBooking"
                                    class="w-full py-4 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm tracking-wide transition shadow-lg shadow-vermilion/20 disabled:opacity-50 cursor-pointer"
                                >
                                    {{ submitting ? 'Issuing Free Passes...' : 'Confirm Free Pass →' }}
                                </button>

                                <div class="flex items-center justify-center gap-1.5 text-[11px] font-mono text-graphite pt-1">
                                    <svg class="w-3.5 h-3.5 text-forest" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>Encrypted Checkout • Instant QR Delivery</span>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api, authStore, eventCover, formatDate, formatMoney, formatTime, notify } from '../services/api';

const route = useRoute();
const router = useRouter();

const event = ref(null);
const loading = ref(true);
const selectedTierId = ref(null);
const quantity = ref(1);
const submitting = ref(false);
const waitlistBusy = ref(false);
const confirmedBooking = ref(null);

const promoInput = ref('');
const promoBusy = ref(false);
const appliedPromo = ref(null);

const tiers = computed(() => event.value?.ticket_types || []);
const activeTier = computed(() => tiers.value.find(t => t.id === selectedTierId.value) || null);
const availableSeats = computed(() => (activeTier.value ? Math.max(0, activeTier.value.capacity - activeTier.value.sold_count) : 0));
const subtotal = computed(() => (activeTier.value ? Number(activeTier.value.price) * quantity.value : 0));

const daysUntilLabel = computed(() => {
    if (!event.value?.starts_at) return '';
    const diff = Math.ceil((new Date(event.value.starts_at).getTime() - Date.now()) / 86400000);
    if (diff < 0) return 'Completed';
    if (diff === 0) return 'Happening Today';
    if (diff === 1) return 'Starts Tomorrow';
    return `In ${diff} Days`;
});

const discountAmount = computed(() => {
    if (!appliedPromo.value || subtotal.value <= 0) return 0;
    if (appliedPromo.value.discount_type === 'percent') {
        return Math.min(subtotal.value, Math.round(subtotal.value * (Math.min(100, appliedPromo.value.discount_value) / 100) * 100) / 100);
    }
    return Math.min(subtotal.value, Number(appliedPromo.value.discount_value));
});

const finalTotal = computed(() => Math.max(0, Math.round((subtotal.value - discountAmount.value) * 100) / 100));

function chooseTier(t) {
    selectedTierId.value = t.id;
    const maxAllowed = Math.min(10, Math.max(1, t.capacity - t.sold_count));
    if (quantity.value > maxAllowed) quantity.value = maxAllowed;
}

function adjustQty(delta) {
    if (!activeTier.value) return;
    const left = Math.max(1, availableSeats.value);
    quantity.value = Math.max(1, Math.min(Math.min(10, left), quantity.value + delta));
}

function copyShareLink() {
    navigator.clipboard.writeText(window.location.href);
    notify('Event link copied to clipboard.');
}

function downloadIcs() {
    if (!event.value) return;
    const ev = event.value;
    const fmt = iso => new Date(iso).toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
    const ics = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//StagePass//Event Calendar//EN',
        'BEGIN:VEVENT',
        `UID:event-${ev.id}@stagepass.pk`,
        `DTSTAMP:${fmt(new Date().toISOString())}`,
        `DTSTART:${fmt(ev.starts_at)}`,
        `DTEND:${fmt(ev.ends_at)}`,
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

async function applyPromo() {
    if (!promoInput.value.trim() || !activeTier.value) return;
    promoBusy.value = true;
    try {
        const res = await api(`/api/events/${event.value.id}/promo-codes/validate`, {
            method: 'POST',
            body: JSON.stringify({
                code: promoInput.value.trim(),
                ticket_type_id: activeTier.value.id,
                quantity: quantity.value,
            }),
        });
        appliedPromo.value = res;
        notify(`Promo code ${res.code} applied!`);
    } catch (err) {
        appliedPromo.value = null;
        notify(err.message, 'error');
    } finally {
        promoBusy.value = false;
    }
}

function clearPromo() {
    appliedPromo.value = null;
    promoInput.value = '';
}

async function joinWaitlist() {
    if (!authStore.token) {
        router.push({ name: 'login', query: { redirect: route.fullPath } });
        return;
    }
    waitlistBusy.value = true;
    try {
        const res = await api(`/api/ticket-types/${activeTier.value.id}/waitlist`, {
            method: 'POST',
            body: JSON.stringify({ quantity: 1 }),
        });
        notify(res.message || 'Added to waitlist!');
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        waitlistBusy.value = false;
    }
}

async function submitBooking() {
    if (!authStore.token) {
        router.push({ name: 'login', query: { redirect: route.fullPath } });
        return;
    }
    submitting.value = true;
    try {
        const booking = await api('/api/bookings', {
            method: 'POST',
            body: JSON.stringify({
                ticket_type_id: selectedTierId.value,
                quantity: quantity.value,
                promo_code: appliedPromo.value?.code || null,
            }),
        });
        confirmedBooking.value = booking;
        clearPromo();
        notify(`Order #SP-${String(booking.id).padStart(4, '0')} confirmed!`);
        await loadEvent();
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        submitting.value = false;
    }
}

async function redirectToStripeCheckout() {
    if (!authStore.token) {
        router.push({ name: 'login', query: { redirect: route.fullPath } });
        return;
    }
    submitting.value = true;
    try {
        const res = await api('/api/payments/checkout-session', {
            method: 'POST',
            body: JSON.stringify({
                ticket_type_id: selectedTierId.value,
                quantity: quantity.value,
                promo_code: appliedPromo.value?.code || null,
            }),
        });
        if (res.free) {
            await submitBooking();
            return;
        }
        if (res.url) {
            window.location.href = res.url;
        }
    } catch (err) {
        notify(err.message, 'error');
        submitting.value = false;
    }
}

async function downloadPdf(bookingId) {
    const res = await fetch(`/api/bookings/${bookingId}/pdf`, {
        headers: { Authorization: `Bearer ${authStore.token}` },
    });
    if (!res.ok) return notify('Unable to download PDF.', 'error');
    const url = URL.createObjectURL(await res.blob());
    const a = document.createElement('a');
    a.href = url;
    a.download = `stagepass-booking-${bookingId}.pdf`;
    a.click();
    URL.revokeObjectURL(url);
}

async function loadEvent() {
    try {
        const data = await api(`/api/events/${route.params.id}`);
        event.value = data;
        const firstOpen = (data.ticket_types || []).find(t => t.capacity - t.sold_count > 0);
        selectedTierId.value = firstOpen?.id || data.ticket_types?.[0]?.id || null;
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        loading.value = false;
    }
}

onMounted(loadEvent);
</script>
