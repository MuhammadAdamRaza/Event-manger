<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Community Hosting Editorial Hero -->
        <div class="bg-editorial-dark text-paper rounded-3xl p-6 sm:p-9 mb-8 border border-white/10 shadow-xl">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 font-mono text-[10px] uppercase tracking-widest text-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-vermilion"></span> Community Creator Studio
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-white">Host Your Own Experience</h1>
                    <p class="text-sm text-neutral-300 max-w-xl">
                        Design your event page, set multi-tier pricing, and submit for approval. Once approved, tickets go on sale across the StagePass calendar.
                    </p>
                </div>

                <!-- 3-Step Visual Journey -->
                <div class="grid grid-cols-3 gap-2.5 sm:gap-3 text-xs">
                    <div class="p-3.5 rounded-2xl bg-white/6 border border-white/10">
                        <div class="font-mono text-[10px] text-vermilion font-bold">STEP 01</div>
                        <div class="font-display font-bold text-white mt-0.5">Craft Listing</div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/6 border border-white/10">
                        <div class="font-mono text-[10px] text-amber-300 font-bold">STEP 02</div>
                        <div class="font-display font-bold text-white mt-0.5">Fast Review</div>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-white/6 border border-white/10">
                        <div class="font-mono text-[10px] text-emerald-400 font-bold">STEP 03</div>
                        <div class="font-display font-bold text-white mt-0.5">Live Box Office</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Segmented Switcher -->
        <div class="flex items-center gap-2 mb-8">
            <button
                type="button"
                @click="activeSection = 'create'"
                :class="[
                    'px-5 py-2.5 rounded-full text-xs font-bold transition cursor-pointer',
                    activeSection === 'create' ? 'bg-ink text-paper shadow-xs' : 'bg-ivory border border-line text-graphite hover:text-ink',
                ]"
            >
                + New Event Proposal
            </button>
            <button
                type="button"
                @click="activeSection = 'list'"
                :class="[
                    'px-5 py-2.5 rounded-full text-xs font-bold transition cursor-pointer flex items-center gap-2',
                    activeSection === 'list' ? 'bg-ink text-paper shadow-xs' : 'bg-ivory border border-line text-graphite hover:text-ink',
                ]"
            >
                <span>My Proposals</span>
                <span class="px-1.5 py-0.5 rounded-full bg-sand text-ink font-mono text-[10px] leading-none">{{ meta.total }}</span>
            </button>
        </div>

        <!-- SECTION 1: CREATE PROPOSAL + LIVE CARD PREVIEW -->
        <div v-if="activeSection === 'create'" class="grid lg:grid-cols-12 gap-8 items-start">
            <section class="lg:col-span-7 card-elevated rounded-3xl p-6 sm:p-8">
                <h2 class="font-display text-2xl font-bold text-ink mb-1">Event Details &amp; Ticketing</h2>
                <p class="text-xs text-graphite mb-6">Complete your listing details below — watch your live preview update on the right.</p>

                <form @submit.prevent="submitProposal" class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Event Title</label>
                        <input v-model="form.title" type="text" required placeholder="e.g. Acoustic Rooftop Sessions — Winter Edition" class="input-pro">
                    </div>

                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Category</label>
                            <select v-model="form.category" class="input-pro">
                                <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">City</label>
                            <select v-model="form.city" class="input-pro">
                                <option value="Lahore">Lahore</option>
                                <option value="Karachi">Karachi</option>
                                <option value="Islamabad">Islamabad</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Venue</label>
                            <input v-model="form.venue" type="text" required placeholder="e.g. Alhamra Amphitheatre" class="input-pro">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Starts At</label>
                            <input v-model="form.starts_at" type="datetime-local" required class="input-pro">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Ends At</label>
                            <input v-model="form.ends_at" type="datetime-local" required class="input-pro">
                        </div>
                    </div>

                    <!-- Curated Cover Artwork Picker -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Choose Cover Artwork</label>
                        <div class="grid grid-cols-6 gap-2 mb-2.5">
                            <button
                                v-for="(img, idx) in FALLBACK_IMAGES"
                                :key="idx"
                                type="button"
                                @click="form.image_url = img"
                                :class="[
                                    'h-12 rounded-xl overflow-hidden border-2 transition cursor-pointer',
                                    form.image_url === img ? 'border-vermilion scale-105 shadow-sm' : 'border-transparent opacity-75 hover:opacity-100',
                                ]"
                            >
                                <img :src="img" alt="Cover preset" class="w-full h-full object-cover">
                            </button>
                        </div>
                        <input v-model="form.image_url" type="url" placeholder="Or paste a custom cover image URL..." class="input-pro !text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Experience Story &amp; Lineup</label>
                        <textarea v-model="form.description" rows="3" placeholder="Share the agenda, speakers, performers, and entry notes..." class="input-pro"></textarea>
                    </div>

                    <!-- Ticket Tiers -->
                    <div class="pt-4 border-t border-line">
                        <div class="flex items-center justify-between mb-2.5">
                            <label class="text-xs font-bold uppercase tracking-wider text-ink">Ticket Tiers</label>
                            <button type="button" @click="form.ticket_types.push({ name: '', price: 1500, capacity: 50 })" class="text-xs font-bold text-vermilion hover:underline cursor-pointer">
                                + Add Another Tier
                            </button>
                        </div>
                        <div class="space-y-2.5">
                            <div v-for="(tier, idx) in form.ticket_types" :key="idx" class="grid grid-cols-12 gap-2 items-center bg-paper p-3 rounded-2xl border border-line">
                                <input v-model="tier.name" type="text" required placeholder="Tier Name (e.g. Early Bird)" class="col-span-5 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                                <input v-model.number="tier.price" type="number" min="0" required placeholder="Price (PKR)" class="col-span-3 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                                <input v-model.number="tier.capacity" type="number" min="1" required placeholder="Seats" class="col-span-3 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                                <button v-if="form.ticket_types.length > 1" type="button" @click="form.ticket_types.splice(idx, 1)" class="col-span-1 text-center text-rose-600 font-bold text-base cursor-pointer">&times;</button>
                            </div>
                        </div>
                    </div>

                    <button :disabled="submitting" type="submit"
                        class="w-full py-4 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition disabled:opacity-60 cursor-pointer shadow-lg shadow-vermilion/20">
                        {{ submitting ? 'Submitting Proposal...' : 'Submit Event Proposal →' }}
                    </button>
                </form>
            </section>

            <!-- Right Sticky Live Storefront Preview -->
            <aside class="lg:col-span-5 lg:sticky lg:top-28 space-y-4">
                <div class="font-mono text-[11px] uppercase tracking-widest text-graphite font-bold px-1">
                    Live Calendar Card Preview
                </div>

                <div class="card-elevated rounded-3xl overflow-hidden">
                    <div class="relative h-56 bg-sand overflow-hidden">
                        <img :src="form.image_url || FALLBACK_IMAGES[0]" alt="Preview" class="w-full h-full object-cover">
                        <span class="absolute top-4 left-4 px-3 py-1 rounded-full text-[11px] font-bold bg-ivory/95 border border-line text-ink">
                            {{ form.category }}
                        </span>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="font-mono text-xs text-graphite">
                            {{ form.starts_at ? formatDate(form.starts_at) : 'Select a date & time' }}
                        </div>
                        <h3 class="font-display text-2xl font-bold text-ink leading-snug">
                            {{ form.title || 'Your Event Title Appears Here' }}
                        </h3>
                        <p class="text-xs text-graphite">
                            {{ form.venue || 'Venue Name' }}, {{ form.city }}
                        </p>
                        <div class="pt-4 border-t border-line flex items-center justify-between">
                            <div>
                                <span class="font-mono text-[10px] uppercase text-graphite block">Starting From</span>
                                <span class="font-mono text-sm font-bold text-ink">{{ previewMinPrice }}</span>
                            </div>
                            <span class="px-4 py-2 rounded-full bg-ink text-paper font-display font-bold text-xs">
                                {{ previewTotalCapacity }} Total Seats
                            </span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        <!-- SECTION 2: MY SUBMITTED PROPOSALS -->
        <section v-else class="space-y-4">
            <div v-if="loading" class="space-y-4">
                <div v-for="n in 2" :key="n" class="card-elevated rounded-3xl h-36 animate-pulse"></div>
            </div>

            <div v-else-if="!submissions.length" class="card-elevated rounded-3xl p-16 text-center">
                <h3 class="font-display text-xl font-bold text-ink mb-2">No event proposals submitted yet</h3>
                <p class="text-sm text-graphite mb-6">Launch your first community event using the proposal builder.</p>
                <button type="button" @click="activeSection = 'create'" class="px-6 py-3 rounded-full bg-vermilion text-white font-display font-bold text-xs cursor-pointer">
                    + Draft First Proposal
                </button>
            </div>

            <div v-else class="space-y-4">
                <div v-for="(ev, idx) in submissions" :key="ev.id" class="card-elevated rounded-3xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                    <div class="flex items-start gap-4">
                        <img :src="eventCover(ev, idx)" :alt="ev.title" class="w-24 h-24 rounded-2xl object-cover bg-sand shrink-0 hidden sm:block">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span
                                    :class="[
                                        'px-2.5 py-0.5 rounded-full font-mono text-[10px] font-bold uppercase',
                                        ev.status === 'approved'
                                            ? 'bg-emerald-100 text-emerald-900'
                                            : ev.status === 'rejected'
                                              ? 'bg-rose-100 text-rose-900'
                                              : 'bg-amber-100 text-amber-900',
                                    ]"
                                >
                                    {{ ev.status === 'approved' ? '✓ Approved & Live' : ev.status === 'rejected' ? 'Declined' : 'In Review' }}
                                </span>
                                <span class="font-mono text-xs text-graphite">{{ formatDate(ev.starts_at) }}</span>
                            </div>
                            <h3 class="font-display text-xl font-bold text-ink">{{ ev.title }}</h3>
                            <p class="text-xs text-graphite">{{ ev.venue }}<template v-if="ev.city">, {{ ev.city }}</template></p>

                            <div class="flex flex-wrap gap-1.5 pt-1">
                                <span v-for="tt in (ev.ticket_types || [])" :key="tt.id" class="px-2.5 py-0.5 rounded-lg bg-paper border border-line font-mono text-[10px] text-ink">
                                    {{ tt.name }} • {{ formatMoney(tt.price) }} ({{ tt.capacity }} seats)
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="shrink-0">
                        <RouterLink v-if="ev.status === 'approved'" :to="`/events/${ev.id}`" class="inline-block px-5 py-2.5 rounded-full bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition">
                            Open Box Office →
                        </RouterLink>
                        <span v-else-if="ev.status === 'pending'" class="font-mono text-xs text-graphite">Awaiting organizer review</span>
                    </div>
                </div>

                <PaginationBar :meta="meta" label="proposals" @change="loadSubmissions" />
            </div>
        </section>
    </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import PaginationBar from '../components/PaginationBar.vue';
import { FALLBACK_IMAGES, api, eventCover, formatDate, formatMoney, notify } from '../services/api';

const categories = ['Conference', 'Live Music', 'Workshop', 'Tech & AI', 'Arts & Culture'];
const activeSection = ref('create');
const loading = ref(true);
const submitting = ref(false);
const submissions = ref([]);
const meta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });

const form = reactive({
    title: '',
    category: 'Conference',
    city: 'Lahore',
    venue: '',
    starts_at: '',
    ends_at: '',
    image_url: FALLBACK_IMAGES[0],
    description: '',
    ticket_types: [{ name: 'General Admission', price: 1500, capacity: 60 }],
});

const previewMinPrice = computed(() => {
    if (!form.ticket_types.length) return 'TBA';
    const min = Math.min(...form.ticket_types.map(t => Number(t.price || 0)));
    return formatMoney(min);
});

const previewTotalCapacity = computed(() =>
    form.ticket_types.reduce((sum, t) => sum + Number(t.capacity || 0), 0)
);

async function loadSubmissions(page = 1) {
    loading.value = true;
    try {
        const res = await api(`/api/my-events?page=${page}&per_page=5`);
        submissions.value = res.data || [];
        meta.value = {
            current_page: res.current_page || 1,
            last_page: res.last_page || 1,
            total: res.total || 0,
            from: res.from || 0,
            to: res.to || 0,
        };
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        loading.value = false;
    }
}

async function submitProposal() {
    submitting.value = true;
    try {
        const payload = { ...form };
        if (!payload.image_url) delete payload.image_url;
        await api('/api/events', {
            method: 'POST',
            body: JSON.stringify(payload),
        });
        notify('Proposal submitted! It will go live once approved.');
        form.title = '';
        form.venue = '';
        form.description = '';
        activeSection.value = 'list';
        await loadSubmissions(1);
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        submitting.value = false;
    }
}

onMounted(() => loadSubmissions(1));
</script>
