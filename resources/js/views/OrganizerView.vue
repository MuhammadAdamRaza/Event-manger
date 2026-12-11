<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <div class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-semibold">Host Control Center</div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink mt-1">Organizer Studio</h1>
                <p class="text-sm text-graphite mt-1">Publish live experiences, manage promo codes, export attendee CSVs, broadcast updates, and monitor live check-ins.</p>
            </div>
            <RouterLink to="/scanner" class="px-5 py-2.5 rounded-full bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition">
                Open Gate Scanner →
            </RouterLink>
        </div>

        <!-- KPI Analytics Strip -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
            <div class="bg-ivory border border-line rounded-2xl p-5">
                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Hosted Events</div>
                <div class="font-display text-3xl font-bold text-ink mt-1">{{ stats.events_count }}</div>
            </div>
            <div class="bg-ivory border border-line rounded-2xl p-5">
                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Seats Sold / Capacity</div>
                <div class="font-display text-3xl font-bold text-ink mt-1">
                    {{ stats.total_sold }} <span class="text-base font-normal text-graphite">/ {{ stats.total_capacity }}</span>
                </div>
            </div>
            <div class="bg-ivory border border-line rounded-2xl p-5">
                <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Gross Box Office</div>
                <div class="font-display text-3xl font-bold text-vermilion mt-1">{{ formatMoney(stats.gross_revenue) }}</div>
            </div>
            <div class="bg-ivory border border-line rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <div class="font-mono text-[10px] uppercase tracking-wider text-graphite">Verified Gate Check-Ins</div>
                    <span class="inline-flex items-center gap-1 font-mono text-[10px] text-forest font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> LIVE
                    </span>
                </div>
                <div class="font-display text-3xl font-bold text-forest mt-1">
                    {{ stats.checked_in_count }}
                    <span class="text-sm font-mono font-normal text-graphite">({{ checkInRate }}%)</span>
                </div>
            </div>
        </div>

        <!-- Pending Attendee Event Approvals -->
        <section v-if="pendingEvents.length" class="mb-10 bg-amber-50/70 border border-amber-300 rounded-3xl p-6 space-y-4">
            <div>
                <div class="font-mono text-[10px] uppercase tracking-widest text-amber-800 font-bold">Moderation Queue</div>
                <h2 class="font-display text-xl font-bold text-ink">Pending Event Requests ({{ pendingMeta.total }})</h2>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                <div v-for="pe in pendingEvents" :key="pe.id" class="bg-ivory border border-line rounded-2xl p-5 flex flex-col justify-between gap-4">
                    <div>
                        <div class="font-mono text-[10px] text-graphite mb-1">
                            Submitted by <strong class="text-ink">{{ pe.organizer?.name }}</strong> • {{ formatDate(pe.starts_at) }}
                        </div>
                        <h3 class="font-display text-lg font-bold text-ink">{{ pe.title }}</h3>
                        <p class="text-xs text-graphite mt-0.5">{{ pe.venue }}<template v-if="pe.city">, {{ pe.city }}</template></p>
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-line">
                        <button type="button" @click="moderateEvent(pe.id, 'approve')" class="flex-1 py-2 rounded-xl bg-forest hover:bg-emerald-800 text-white font-display font-bold text-xs cursor-pointer">
                            Approve &amp; Publish
                        </button>
                        <button type="button" @click="moderateEvent(pe.id, 'reject')" class="flex-1 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-display font-bold text-xs cursor-pointer">
                            Reject
                        </button>
                    </div>
                </div>
            </div>
            <PaginationBar :meta="pendingMeta" label="pending requests" @change="loadPending" />
        </section>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Launch New Event with Multi-Tier Builder -->
            <section class="lg:col-span-5 bg-ivory border border-line rounded-3xl p-6 shadow-sm">
                <h2 class="font-display text-xl font-bold text-ink mb-1">Publish New Event</h2>
                <p class="text-xs text-graphite mb-5">Your event and all its ticket tiers will appear immediately on the live calendar.</p>

                <form @submit.prevent="publishEvent" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Event Title</label>
                        <input v-model="form.title" type="text" required placeholder="e.g. Lahore AI & Cloud Summit 2027"
                            class="w-full px-4 py-2.5 rounded-xl bg-paper border border-line focus:border-ink focus:outline-none text-sm text-ink">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Category</label>
                            <select v-model="form.category" class="w-full px-3.5 py-2.5 rounded-xl bg-paper border border-line text-sm text-ink">
                                <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">City</label>
                            <select v-model="form.city" class="w-full px-3.5 py-2.5 rounded-xl bg-paper border border-line text-sm text-ink">
                                <option value="Lahore">Lahore</option>
                                <option value="Karachi">Karachi</option>
                                <option value="Islamabad">Islamabad</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Venue Name</label>
                        <input v-model="form.venue" type="text" required placeholder="e.g. Alhamra Arts Council, Hall 1"
                            class="w-full px-4 py-2.5 rounded-xl bg-paper border border-line focus:border-ink focus:outline-none text-sm text-ink">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Starts At</label>
                            <input v-model="form.starts_at" type="datetime-local" required
                                class="w-full px-3 py-2.5 rounded-xl bg-paper border border-line text-xs text-ink">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Ends At</label>
                            <input v-model="form.ends_at" type="datetime-local" required
                                class="w-full px-3 py-2.5 rounded-xl bg-paper border border-line text-xs text-ink">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Cover Artwork URL (Optional)</label>
                        <input v-model="form.image_url" type="url" placeholder="https://images.unsplash.com/..."
                            class="w-full px-4 py-2.5 rounded-xl bg-paper border border-line focus:border-ink focus:outline-none text-sm text-ink">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Description</label>
                        <textarea v-model="form.description" rows="3" placeholder="Highlight speakers, lineup, and schedule..."
                            class="w-full px-4 py-2.5 rounded-xl bg-paper border border-line focus:border-ink focus:outline-none text-sm text-ink"></textarea>
                    </div>

                    <!-- Dynamic Ticket Tiers -->
                    <div class="pt-3 border-t border-line">
                        <div class="flex items-center justify-between mb-2.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-ink">Ticket Tiers</label>
                            <button type="button" @click="addTierRow" class="text-xs font-bold text-vermilion hover:underline cursor-pointer">
                                + Add Tier
                            </button>
                        </div>

                        <div class="space-y-2.5">
                            <div v-for="(tier, idx) in form.ticket_types" :key="idx" class="grid grid-cols-12 gap-2 items-center bg-paper p-2.5 rounded-xl border border-line">
                                <input v-model="tier.name" type="text" required placeholder="Tier (e.g. VIP)" class="col-span-5 px-2.5 py-1.5 rounded-lg bg-ivory border border-line text-xs">
                                <input v-model.number="tier.price" type="number" min="0" required placeholder="Price" class="col-span-3 px-2.5 py-1.5 rounded-lg bg-ivory border border-line text-xs">
                                <input v-model.number="tier.capacity" type="number" min="1" required placeholder="Seats" class="col-span-3 px-2.5 py-1.5 rounded-lg bg-ivory border border-line text-xs">
                                <button v-if="form.ticket_types.length > 1" type="button" @click="form.ticket_types.splice(idx, 1)" class="col-span-1 text-center text-rose-600 font-bold cursor-pointer">
                                    &times;
                                </button>
                            </div>
                        </div>
                    </div>

                    <button :disabled="creating" type="submit"
                        class="w-full py-3.5 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition disabled:opacity-60 cursor-pointer">
                        {{ creating ? 'Publishing to Calendar...' : 'Publish Event & Ticket Tiers →' }}
                    </button>
                </form>
            </section>

            <!-- Right: My Hosted Events -->
            <section class="lg:col-span-7 space-y-4">
                <h2 class="font-display text-xl font-bold text-ink">My Hosted Schedule ({{ eventsMeta.total }})</h2>

                <div v-if="loading" class="p-12 rounded-3xl bg-ivory border border-line text-center font-mono text-xs text-graphite">
                    LOADING ORGANIZER PORTFOLIO...
                </div>

                <div v-else-if="!myEvents.length" class="p-12 rounded-3xl bg-ivory border border-line text-center text-sm text-graphite">
                    You haven't published any events yet. Use the builder on the left to launch your first experience!
                </div>

                <div v-for="ev in myEvents" :key="ev.id" class="bg-ivory border border-line rounded-3xl p-6 shadow-sm space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2.5 py-0.5 rounded-full bg-sand text-ink font-mono text-[10px] font-bold uppercase">{{ ev.category || 'Conference' }}</span>
                                <span class="font-mono text-xs text-graphite">{{ formatDate(ev.starts_at) }}</span>
                            </div>
                            <RouterLink :to="`/events/${ev.id}`" class="font-display text-xl font-bold text-ink hover:text-vermilion transition">
                                {{ ev.title }}
                            </RouterLink>
                            <div class="text-xs text-graphite mt-0.5">{{ ev.venue }}<template v-if="ev.city">, {{ ev.city }}</template></div>
                        </div>

                        <button type="button" @click="removeEvent(ev)" class="px-3.5 py-1.5 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">
                            Delete
                        </button>
                    </div>

                    <!-- Organizer Action Toolbar: Attendees/Refunds, CSV Export, Email Broadcast -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="openAttendeesModal(ev)"
                            class="px-3.5 py-1.5 rounded-full bg-paper hover:bg-sand border border-line text-xs font-bold text-ink cursor-pointer">
                            Attendees &amp; Refunds
                        </button>
                        <button type="button" @click="exportCsv(ev)"
                            class="px-3.5 py-1.5 rounded-full bg-paper hover:bg-sand border border-line text-xs font-bold text-ink cursor-pointer">
                            Export CSV ↓
                        </button>
                        <button type="button" @click="openBroadcastModal(ev)"
                            class="px-3.5 py-1.5 rounded-full bg-ink hover:bg-vermilion text-paper text-xs font-bold transition cursor-pointer">
                            Email Broadcast
                        </button>
                    </div>

                    <!-- Tiers Breakdown -->
                    <div class="space-y-2 pt-2 border-t border-line">
                        <div v-for="tt in (ev.ticket_types || [])" :key="tt.id" class="flex items-center justify-between text-xs bg-paper px-3.5 py-2.5 rounded-xl border border-line">
                            <div>
                                <span class="font-bold text-ink">{{ tt.name }}</span>
                                <span class="font-mono text-graphite ml-2">{{ formatMoney(tt.price) }}</span>
                            </div>
                            <div class="font-mono font-semibold text-ink">
                                {{ tt.sold_count }} / {{ tt.capacity }} sold
                            </div>
                        </div>
                    </div>

                    <!-- Quick Add Extra Tier Inline -->
                    <form @submit.prevent="addSingleTier(ev.id)" class="flex flex-wrap gap-2 pt-1">
                        <input v-model="extraTier[ev.id].name" type="text" required placeholder="New tier name" class="flex-1 min-w-[120px] px-3 py-2 rounded-xl bg-paper border border-line text-xs">
                        <input v-model.number="extraTier[ev.id].price" type="number" min="0" required placeholder="Price" class="w-24 px-3 py-2 rounded-xl bg-paper border border-line text-xs">
                        <input v-model.number="extraTier[ev.id].capacity" type="number" min="1" required placeholder="Seats" class="w-24 px-3 py-2 rounded-xl bg-paper border border-line text-xs">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-ink hover:bg-vermilion text-paper text-xs font-bold transition cursor-pointer">
                            + Add Tier
                        </button>
                    </form>

                    <!-- Promo Codes Section -->
                    <div class="pt-3 border-t border-line space-y-2.5">
                        <div class="font-mono text-[10px] uppercase tracking-wider text-graphite font-bold">
                            Promo Codes ({{ (ev.promo_codes || []).length }})
                        </div>
                        <div v-if="(ev.promo_codes || []).length" class="flex flex-wrap gap-2">
                            <div
                                v-for="pc in ev.promo_codes"
                                :key="pc.id"
                                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-950 font-mono text-[11px]"
                            >
                                <strong>{{ pc.code }}</strong>
                                <span>{{ pc.discount_type === 'percent' ? `${pc.discount_value}%` : formatMoney(pc.discount_value) }}</span>
                                <span class="text-graphite">({{ pc.used_count }}/{{ pc.max_uses ?? '∞' }})</span>
                                <button type="button" @click="deletePromo(ev.id, pc.id)" class="text-rose-600 font-bold cursor-pointer">&times;</button>
                            </div>
                        </div>

                        <form @submit.prevent="createPromo(ev.id)" class="flex flex-wrap gap-2">
                            <input v-model="promoForm[ev.id].code" type="text" required placeholder="CODE20" class="w-28 px-3 py-1.5 rounded-xl bg-paper border border-line font-mono text-xs uppercase">
                            <select v-model="promoForm[ev.id].discount_type" class="px-2.5 py-1.5 rounded-xl bg-paper border border-line text-xs">
                                <option value="percent">% Off</option>
                                <option value="fixed">PKR Off</option>
                            </select>
                            <input v-model.number="promoForm[ev.id].discount_value" type="number" min="1" step="0.01" required placeholder="Value" class="w-20 px-3 py-1.5 rounded-xl bg-paper border border-line text-xs">
                            <input v-model.number="promoForm[ev.id].max_uses" type="number" min="1" placeholder="Max uses" class="w-24 px-3 py-1.5 rounded-xl bg-paper border border-line text-xs">
                            <button type="submit" class="px-3.5 py-1.5 rounded-xl border border-ink bg-ivory hover:bg-ink hover:text-paper text-xs font-bold transition cursor-pointer">
                                + Promo
                            </button>
                        </form>
                    </div>
                </div>

                <PaginationBar :meta="eventsMeta" label="hosted events" @change="loadStudio" />
            </section>
        </div>

        <!-- Attendees & Refunds Modal -->
        <div v-if="attendeesModalEvent" @click="attendeesModalEvent = null" class="fixed inset-0 z-50 bg-ink/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div @click.stop class="bg-ivory border border-line rounded-3xl max-w-3xl w-full max-h-[85vh] overflow-y-auto p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <div>
                        <div class="font-mono text-[10px] uppercase text-vermilion font-bold">Attendee Roster</div>
                        <h3 class="font-display text-xl font-bold text-ink">{{ attendeesModalEvent.title }}</h3>
                    </div>
                    <button type="button" @click="attendeesModalEvent = null" class="w-9 h-9 rounded-full bg-paper border border-line font-bold cursor-pointer">&times;</button>
                </div>

                <div v-if="attendeesLoading" class="py-10 text-center font-mono text-xs text-graphite">LOADING ATTENDEES...</div>
                <div v-else-if="!eventAttendees.length" class="py-10 text-center text-sm text-graphite">No bookings yet for this event.</div>
                <div v-else class="space-y-2.5">
                    <div v-for="bk in eventAttendees" :key="bk.id" class="p-4 rounded-2xl bg-paper border border-line flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="font-display font-bold text-sm text-ink">{{ bk.user?.name }} <span class="font-mono text-xs font-normal text-graphite">({{ bk.user?.email }})</span></div>
                            <div class="font-mono text-xs text-graphite mt-0.5">
                                {{ bk.ticket_type?.name }} × {{ bk.quantity }} • {{ formatMoney(bk.total_amount) }}
                                <span v-if="bk.promo_code" class="text-amber-800">• Promo {{ bk.promo_code.code }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span :class="['px-2.5 py-1 rounded-full font-mono text-[10px] font-bold uppercase', bk.status === 'refunded' ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-900']">
                                {{ bk.status }}
                            </span>
                            <button
                                v-if="bk.status === 'confirmed' && !(bk.tickets || []).some(t => t.checked_in_at)"
                                type="button"
                                @click="issueOrganizerRefund(bk.id)"
                                class="px-3 py-1.5 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer"
                            >
                                Refund
                            </button>
                        </div>
                    </div>
                    <PaginationBar :meta="attendeesMeta" label="bookings" @change="loadEventAttendees" />
                </div>
            </div>
        </div>

        <!-- Email Broadcast Modal -->
        <div v-if="broadcastModalEvent" @click="broadcastModalEvent = null" class="fixed inset-0 z-50 bg-ink/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div @click.stop class="bg-ivory border border-line rounded-3xl max-w-lg w-full p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-line pb-3">
                    <div>
                        <div class="font-mono text-[10px] uppercase text-vermilion font-bold">Queued Attendee Broadcast</div>
                        <h3 class="font-display text-xl font-bold text-ink">{{ broadcastModalEvent.title }}</h3>
                    </div>
                    <button type="button" @click="broadcastModalEvent = null" class="w-9 h-9 rounded-full bg-paper border border-line font-bold cursor-pointer">&times;</button>
                </div>

                <form @submit.prevent="sendBroadcast" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Email Subject</label>
                        <input v-model="broadcastForm.subject" type="text" required placeholder="e.g. Doors open at 6:30 PM!"
                            class="w-full px-4 py-2.5 rounded-xl bg-paper border border-line text-sm text-ink">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Message to All Confirmed Attendees</label>
                        <textarea v-model="broadcastForm.message" rows="5" required placeholder="Share parking info, gate updates, or schedule changes..."
                            class="w-full px-4 py-2.5 rounded-xl bg-paper border border-line text-sm text-ink"></textarea>
                    </div>
                    <button :disabled="broadcastBusy" type="submit"
                        class="w-full py-3.5 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition disabled:opacity-60 cursor-pointer">
                        {{ broadcastBusy ? 'Queueing Broadcast...' : 'Queue Email Broadcast →' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import PaginationBar from '../components/PaginationBar.vue';
import { api, authStore, formatDate, formatMoney, notify } from '../services/api';
import { getEcho } from '../services/echo';

const categories = ['Conference', 'Live Music', 'Workshop', 'Tech & AI', 'Arts & Culture'];

const loading = ref(true);
const creating = ref(false);
const myEvents = ref([]);
const eventsMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });
const pendingEvents = ref([]);
const pendingMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });

const stats = reactive({
    events_count: 0,
    total_capacity: 0,
    total_sold: 0,
    gross_revenue: 0,
    checked_in_count: 0,
});

const checkInRate = computed(() => {
    if (!stats.total_sold) return 0;
    return Math.min(100, Math.round((stats.checked_in_count / stats.total_sold) * 100));
});

const extraTier = reactive({});
const promoForm = reactive({});

const attendeesModalEvent = ref(null);
const attendeesLoading = ref(false);
const eventAttendees = ref([]);
const attendeesMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });

const broadcastModalEvent = ref(null);
const broadcastBusy = ref(false);
const broadcastForm = reactive({ subject: '', message: '' });

const form = reactive({
    title: '',
    category: 'Conference',
    city: 'Lahore',
    venue: '',
    starts_at: '',
    ends_at: '',
    image_url: '',
    description: '',
    ticket_types: [
        { name: 'General Admission', price: 1500, capacity: 100 },
        { name: 'VIP Front Row', price: 4000, capacity: 30 },
    ],
});

function addTierRow() {
    form.ticket_types.push({ name: '', price: 1000, capacity: 50 });
}

async function loadStudio(page = 1) {
    loading.value = true;
    try {
        const res = await api(`/api/organizer/events?page=${page}&per_page=4`);
        Object.assign(stats, res.stats || {});
        const paged = res.events || {};
        myEvents.value = Array.isArray(paged) ? paged : (paged.data || []);
        eventsMeta.value = {
            current_page: paged.current_page || 1,
            last_page: paged.last_page || 1,
            total: paged.total || myEvents.value.length,
            from: paged.from || 0,
            to: paged.to || 0,
        };
        for (const ev of myEvents.value) {
            if (!extraTier[ev.id]) extraTier[ev.id] = { name: '', price: '', capacity: '' };
            if (!promoForm[ev.id]) promoForm[ev.id] = { code: '', discount_type: 'percent', discount_value: 20, max_uses: null };
        }
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        loading.value = false;
    }
}

async function loadPending(page = 1) {
    try {
        const res = await api(`/api/organizer/pending-events?page=${page}&per_page=4`);
        pendingEvents.value = res.data || [];
        pendingMeta.value = {
            current_page: res.current_page || 1,
            last_page: res.last_page || 1,
            total: res.total || 0,
            from: res.from || 0,
            to: res.to || 0,
        };
    } catch (err) {
        notify(err.message, 'error');
    }
}

async function moderateEvent(eventId, action) {
    try {
        await api(`/api/events/${eventId}/${action}`, { method: 'POST' });
        notify(action === 'approve' ? 'Event approved and published to calendar!' : 'Event rejected.');
        await Promise.all([loadStudio(eventsMeta.value.current_page), loadPending(pendingMeta.value.current_page)]);
    } catch (err) {
        notify(err.message, 'error');
    }
}

async function publishEvent() {
    creating.value = true;
    try {
        const payload = { ...form };
        if (!payload.image_url) delete payload.image_url;
        await api('/api/events', {
            method: 'POST',
            body: JSON.stringify(payload),
        });
        notify(`"${form.title}" is now live on the calendar!`);
        form.title = '';
        form.venue = '';
        form.description = '';
        form.image_url = '';
        await loadStudio(1);
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        creating.value = false;
    }
}

async function addSingleTier(eventId) {
    try {
        await api(`/api/events/${eventId}/ticket-types`, {
            method: 'POST',
            body: JSON.stringify(extraTier[eventId]),
        });
        notify('Ticket tier added.');
        extraTier[eventId] = { name: '', price: '', capacity: '' };
        await loadStudio(eventsMeta.value.current_page);
    } catch (err) {
        notify(err.message, 'error');
    }
}

async function createPromo(eventId) {
    try {
        const payload = { ...promoForm[eventId] };
        if (!payload.max_uses) delete payload.max_uses;
        await api(`/api/events/${eventId}/promo-codes`, {
            method: 'POST',
            body: JSON.stringify(payload),
        });
        notify(`Promo code ${payload.code.toUpperCase()} created!`);
        promoForm[eventId] = { code: '', discount_type: 'percent', discount_value: 20, max_uses: null };
        await loadStudio(eventsMeta.value.current_page);
    } catch (err) {
        notify(err.message, 'error');
    }
}

async function deletePromo(eventId, promoId) {
    try {
        await api(`/api/events/${eventId}/promo-codes/${promoId}`, { method: 'DELETE' });
        notify('Promo code deleted.');
        await loadStudio(eventsMeta.value.current_page);
    } catch (err) {
        notify(err.message, 'error');
    }
}

async function openAttendeesModal(ev) {
    attendeesModalEvent.value = ev;
    await loadEventAttendees(1);
}

async function loadEventAttendees(page = 1) {
    if (!attendeesModalEvent.value) return;
    attendeesLoading.value = true;
    try {
        const res = await api(`/api/organizer/events/${attendeesModalEvent.value.id}/attendees?page=${page}&per_page=8`);
        eventAttendees.value = res.data || [];
        attendeesMeta.value = {
            current_page: res.current_page || 1,
            last_page: res.last_page || 1,
            total: res.total || 0,
            from: res.from || 0,
            to: res.to || 0,
        };
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        attendeesLoading.value = false;
    }
}

async function issueOrganizerRefund(bookingId) {
    if (!confirm('Refund this attendee booking and release the seats?')) return;
    try {
        const res = await api(`/api/bookings/${bookingId}/refund`, { method: 'POST' });
        notify(res.message || 'Refund issued.');
        await Promise.all([loadEventAttendees(attendeesMeta.value.current_page), loadStudio(eventsMeta.value.current_page)]);
    } catch (err) {
        notify(err.message, 'error');
    }
}

async function exportCsv(ev) {
    const res = await fetch(`/api/organizer/events/${ev.id}/attendees/export`, {
        headers: { Authorization: `Bearer ${authStore.token}` },
    });
    if (!res.ok) return notify('Unable to export CSV.', 'error');
    const url = URL.createObjectURL(await res.blob());
    const a = document.createElement('a');
    a.href = url;
    a.download = `attendees-event-${ev.id}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    notify('Attendee CSV downloaded!');
}

function openBroadcastModal(ev) {
    broadcastModalEvent.value = ev;
    broadcastForm.subject = '';
    broadcastForm.message = '';
}

async function sendBroadcast() {
    if (!broadcastModalEvent.value) return;
    broadcastBusy.value = true;
    try {
        const res = await api(`/api/organizer/events/${broadcastModalEvent.value.id}/broadcast`, {
            method: 'POST',
            body: JSON.stringify(broadcastForm),
        });
        notify(res.message || 'Broadcast queued!');
        broadcastModalEvent.value = null;
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        broadcastBusy.value = false;
    }
}

async function removeEvent(ev) {
    if (!confirm(`Delete "${ev.title}" permanently?`)) return;
    try {
        await api(`/api/events/${ev.id}`, { method: 'DELETE' });
        notify('Event deleted.');
        await loadStudio(eventsMeta.value.current_page);
    } catch (err) {
        notify(err.message, 'error');
    }
}

onMounted(() => {
    loadStudio(1);
    loadPending(1);
    const echo = getEcho();
    if (echo) {
        echo.channel('check-ins').listen('.ticket.checked_in', (payload) => {
            stats.checked_in_count += 1;
            notify(`Live Check-In: ${payload.ticketSummary?.attendee || 'Guest'} (${payload.ticketSummary?.tier || 'Pass'})`);
        });
    }
});

onBeforeUnmount(() => {
    const echo = getEcho();
    if (echo) echo.leave('check-ins');
});
</script>
