<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-12">
        <nav class="flex items-center gap-2 font-mono text-xs text-graphite mb-6">
            <RouterLink to="/" class="hover:text-vermilion font-semibold">← Calendar Schedule</RouterLink>
            <span>/</span>
            <span>{{ event?.category || 'Experience' }}</span>
            <span>/</span>
            <span class="text-ink font-semibold truncate">{{ event?.title || 'Loading...' }}</span>
        </nav>

        <div v-if="loading" class="p-16 rounded-3xl bg-ivory border border-line text-center font-mono text-xs text-graphite">
            LOADING EVENT BOX OFFICE...
        </div>

        <div v-else-if="event" class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            <!-- Left Details -->
            <div class="lg:col-span-7 space-y-8">
                <div class="rounded-3xl overflow-hidden border border-line bg-ink relative h-72 sm:h-96 shadow-sm">
                    <img :src="eventCover(event, 0)" :alt="event.title" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3.5 py-1.5 rounded-full bg-ivory/95 text-ink font-mono text-xs font-bold border border-line">
                        {{ event.category || 'Live Experience' }}
                    </div>
                </div>

                <div>
                    <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-ink leading-tight mb-6">
                        {{ event.title }}
                    </h1>

                    <div class="grid sm:grid-cols-2 gap-4 mb-6">
                        <div class="bg-ivory border border-line rounded-2xl p-4">
                            <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Date &amp; Schedule</div>
                            <div class="font-display font-bold text-sm text-ink mt-1">{{ formatDate(event.starts_at) }}</div>
                            <div class="font-mono text-xs text-graphite">{{ formatTime(event.starts_at) }} – {{ formatTime(event.ends_at) }}</div>
                        </div>
                        <div class="bg-ivory border border-line rounded-2xl p-4">
                            <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Venue Location</div>
                            <div class="font-display font-bold text-sm text-ink mt-1">{{ event.venue }}</div>
                            <div class="font-mono text-xs text-graphite">{{ event.city || 'Main Auditorium' }}</div>
                        </div>
                    </div>

                    <div class="bg-ivory border border-line rounded-3xl p-6 sm:p-8 space-y-4">
                        <h2 class="font-display text-xl font-bold text-ink">About This Event</h2>
                        <p class="text-graphite text-sm sm:text-base leading-relaxed whitespace-pre-line">
                            {{ event.description || 'Experience an unforgettable live gathering. Every booking generates individual QR-coded digital passes and an official PDF ticket queued directly to your email.' }}
                        </p>
                        <div class="pt-5 border-t border-line flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-ink text-paper font-display font-bold flex items-center justify-center">
                                    {{ event.organizer?.name?.charAt(0)?.toUpperCase() || 'O' }}
                                </div>
                                <div>
                                    <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Presented By</div>
                                    <div class="font-display font-bold text-sm text-ink">{{ event.organizer?.name || 'Official StagePass Host' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Box Office Checkout -->
            <aside class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="bg-ivory border-2 border-ink rounded-3xl overflow-hidden shadow-xl">
                    <div class="bg-ink text-paper px-6 py-5 flex items-center justify-between">
                        <div>
                            <span class="font-mono text-[10px] uppercase tracking-widest text-vermilion font-bold block">Official Box Office</span>
                            <h2 class="font-display text-xl font-bold">Select Your Passes</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-white/10 font-mono text-[10px] text-emerald-300">INSTANT QR</span>
                    </div>

                    <div class="p-6 space-y-5">
                        <div v-if="confirmedBooking" class="p-5 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-950 space-y-3">
                            <div class="font-display font-bold text-lg">
                                Order #SP-{{ String(confirmedBooking.id).padStart(4, '0') }} Confirmed!
                            </div>
                            <p class="text-xs leading-relaxed">
                                Your {{ confirmedBooking.quantity }} seat(s) are locked and your QR PDF ticket has been queued to your email.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <RouterLink to="/tickets" class="px-4 py-2 rounded-full bg-ink text-paper text-xs font-bold">
                                    Open Pass Wallet →
                                </RouterLink>
                                <button type="button" @click="downloadPdf(confirmedBooking.id)" class="px-4 py-2 rounded-full bg-emerald-700 text-white text-xs font-bold cursor-pointer">
                                    Download Official PDF
                                </button>
                            </div>
                        </div>

                        <div v-if="!tiers.length" class="p-6 rounded-2xl bg-paper border border-line text-center text-sm text-graphite">
                            Ticket tiers will open soon.
                        </div>

                        <template v-else>
                            <div class="space-y-3">
                                <div
                                    v-for="t in tiers"
                                    :key="t.id"
                                    @click="(t.capacity - t.sold_count) > 0 && chooseTier(t)"
                                    :class="[
                                        'p-4 rounded-2xl border-2 transition',
                                        (t.capacity - t.sold_count) <= 0 ? 'opacity-50 cursor-not-allowed bg-paper border-line' : 'cursor-pointer',
                                        selectedTierId === t.id ? 'border-ink bg-vermilion-soft/40' : 'border-line bg-paper hover:border-ink/50',
                                    ]"
                                >
                                    <div class="flex items-center justify-between gap-3">
                                        <div>
                                            <div class="font-display font-bold text-base text-ink">{{ t.name }}</div>
                                            <div class="font-mono text-[11px] text-graphite">
                                                {{ (t.capacity - t.sold_count) <= 0 ? 'SOLD OUT' : `${t.capacity - t.sold_count} of ${t.capacity} seats left` }}
                                            </div>
                                        </div>
                                        <div class="font-mono font-bold text-base text-ink">{{ formatMoney(t.price) }}</div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="activeTier" class="pt-4 border-t border-line space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-display font-bold text-sm text-ink">Pass Quantity</div>
                                        <div class="font-mono text-[11px] text-graphite">Max 10 passes per transaction</div>
                                    </div>
                                    <div class="inline-flex items-center bg-paper border border-line rounded-2xl p-1">
                                        <button type="button" @click="adjustQty(-1)" class="w-9 h-9 rounded-xl hover:bg-sand font-mono font-bold text-base text-ink cursor-pointer">−</button>
                                        <span class="w-10 text-center font-mono font-bold text-sm text-ink">{{ quantity }}</span>
                                        <button type="button" @click="adjustQty(1)" class="w-9 h-9 rounded-xl hover:bg-sand font-mono font-bold text-base text-ink cursor-pointer">+</button>
                                    </div>
                                </div>

                                <div class="bg-paper border border-line rounded-2xl p-4 space-y-2">
                                    <div class="flex justify-between text-xs text-graphite">
                                        <span>{{ activeTier.name }} × {{ quantity }}</span>
                                        <span class="font-mono">{{ formatMoney(activeTier.price) }} each</span>
                                    </div>
                                    <div class="flex justify-between items-baseline pt-2 border-t border-line">
                                        <span class="font-display font-bold text-sm text-ink">Total Payable</span>
                                        <span class="font-mono text-xl font-bold text-ink">{{ formatMoney(Number(activeTier.price) * quantity) }}</span>
                                    </div>
                                </div>

                                <button
                                    v-if="Number(activeTier.price) * quantity > 0"
                                    type="button"
                                    :disabled="submitting || (activeTier.capacity - activeTier.sold_count) <= 0"
                                    @click="redirectToStripeCheckout"
                                    class="w-full py-4 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm tracking-wide transition shadow-lg shadow-vermilion/20 disabled:opacity-50 cursor-pointer"
                                >
                                    {{ submitting ? 'Redirecting to Checkout...' : 'Proceed to Pay →' }}
                                </button>

                                <button
                                    v-else
                                    type="button"
                                    :disabled="submitting || (activeTier.capacity - activeTier.sold_count) <= 0"
                                    @click="submitBooking"
                                    class="w-full py-4 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm tracking-wide transition shadow-lg shadow-vermilion/20 disabled:opacity-50 cursor-pointer"
                                >
                                    {{ submitting ? 'Issuing Free Passes...' : 'Confirm Free Pass →' }}
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</template>

<script setup>
import { loadStripe } from '@stripe/stripe-js';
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
const confirmedBooking = ref(null);

let stripe = null;
let cardElement = null;

const tiers = computed(() => event.value?.ticket_types || []);
const activeTier = computed(() => tiers.value.find(t => t.id === selectedTierId.value) || null);

function chooseTier(t) {
    selectedTierId.value = t.id;
    const maxAllowed = Math.min(10, Math.max(1, t.capacity - t.sold_count));
    if (quantity.value > maxAllowed) quantity.value = maxAllowed;
}

function adjustQty(delta) {
    if (!activeTier.value) return;
    const left = Math.max(1, activeTier.value.capacity - activeTier.value.sold_count);
    quantity.value = Math.max(1, Math.min(Math.min(10, left), quantity.value + delta));
}

async function submitBooking() {
    if (!authStore.token) {
        router.push({ name: 'login', query: { redirect: route.fullPath } });
        return;
    }
    submitting.value = true;
    try {
        let paymentIntentId = null;
        const total = Number(activeTier.value?.price || 0) * quantity.value;
        if (total > 0) {
            const intentRes = await api('/api/payments/intent', {
                method: 'POST',
                body: JSON.stringify({
                    ticket_type_id: selectedTierId.value,
                    quantity: quantity.value,
                }),
            });

            if (intentRes.intent?.provider === 'stripe' && stripe && cardElement) {
                const { error, paymentIntent } = await stripe.confirmCardPayment(intentRes.intent.client_secret, {
                    payment_method: { card: cardElement },
                });
                if (error) {
                    throw new Error(error.message || 'Card payment failed.');
                }
                paymentIntentId = paymentIntent.id;
            } else {
                paymentIntentId = intentRes.intent?.id || null;
            }
        }

        const booking = await api('/api/bookings', {
            method: 'POST',
            body: JSON.stringify({
                ticket_type_id: selectedTierId.value,
                quantity: quantity.value,
                payment_intent_id: paymentIntentId,
            }),
        });
        confirmedBooking.value = booking;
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
            }),
        });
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

onMounted(async () => {
    await loadEvent();
    const key = import.meta.env.VITE_STRIPE_KEY;
    if (key) {
        stripe = await loadStripe(key);
        if (stripe) {
            const elements = stripe.elements();
            cardElement = elements.create('card', {
                style: {
                    base: {
                        fontSize: '14px',
                        color: '#121210',
                        fontFamily: '"DM Sans", sans-serif',
                    },
                },
            });
            const mountEl = document.getElementById('stripe-card-element');
            if (mountEl) cardElement.mount(mountEl);
        }
    }
});
</script>
