<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <div class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-semibold">Community Hosting</div>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink mt-1">Host Your Own Event</h1>
            <p class="text-sm text-graphite mt-1">Submit your event proposal. Once an organizer approves it, it goes live on the public calendar for everyone to book.</p>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Submit Event Form -->
            <section class="lg:col-span-5 bg-ivory border border-line rounded-3xl p-6 shadow-sm">
                <h2 class="font-display text-xl font-bold text-ink mb-1">Submit Event Proposal</h2>
                <p class="text-xs text-graphite mb-5">Fill in your event details and ticket tiers.</p>

                <form @submit.prevent="submitProposal" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Event Title</label>
                        <input v-model="form.title" type="text" required placeholder="e.g. Lahore Indie Music Night"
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
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Venue</label>
                        <input v-model="form.venue" type="text" required placeholder="e.g. Alhamra Cultural Complex"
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
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Description</label>
                        <textarea v-model="form.description" rows="3" placeholder="Tell attendees what to expect..."
                            class="w-full px-4 py-2.5 rounded-xl bg-paper border border-line focus:border-ink focus:outline-none text-sm text-ink"></textarea>
                    </div>

                    <div class="pt-3 border-t border-line">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold uppercase tracking-wider text-ink">Ticket Tiers</label>
                            <button type="button" @click="form.ticket_types.push({ name: '', price: 1000, capacity: 50 })" class="text-xs font-bold text-vermilion hover:underline cursor-pointer">
                                + Add Tier
                            </button>
                        </div>
                        <div class="space-y-2">
                            <div v-for="(tier, idx) in form.ticket_types" :key="idx" class="grid grid-cols-12 gap-2 items-center bg-paper p-2.5 rounded-xl border border-line">
                                <input v-model="tier.name" type="text" required placeholder="Tier" class="col-span-5 px-2.5 py-1.5 rounded-lg bg-ivory border border-line text-xs">
                                <input v-model.number="tier.price" type="number" min="0" required placeholder="Price" class="col-span-3 px-2.5 py-1.5 rounded-lg bg-ivory border border-line text-xs">
                                <input v-model.number="tier.capacity" type="number" min="1" required placeholder="Seats" class="col-span-3 px-2.5 py-1.5 rounded-lg bg-ivory border border-line text-xs">
                                <button v-if="form.ticket_types.length > 1" type="button" @click="form.ticket_types.splice(idx, 1)" class="col-span-1 text-center text-rose-600 font-bold cursor-pointer">&times;</button>
                            </div>
                        </div>
                    </div>

                    <button :disabled="submitting" type="submit"
                        class="w-full py-3.5 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition disabled:opacity-60 cursor-pointer">
                        {{ submitting ? 'Submitting...' : 'Submit for Approval →' }}
                    </button>
                </form>
            </section>

            <!-- Right: My Submitted Events & Status (Paginated) -->
            <section class="lg:col-span-7 space-y-4">
                <h2 class="font-display text-xl font-bold text-ink">My Hosted Events ({{ meta.total }})</h2>

                <div v-if="loading" class="p-12 rounded-3xl bg-ivory border border-line text-center font-mono text-xs text-graphite">
                    LOADING YOUR SUBMISSIONS...
                </div>

                <div v-else-if="!submissions.length" class="p-12 rounded-3xl bg-ivory border border-line text-center text-sm text-graphite">
                    You haven't submitted any events yet.
                </div>

                <div v-for="ev in submissions" :key="ev.id" class="bg-ivory border border-line rounded-3xl p-6 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1.5">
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
                                    {{ ev.status }}
                                </span>
                                <span class="font-mono text-xs text-graphite">{{ formatDate(ev.starts_at) }}</span>
                            </div>
                            <h3 class="font-display text-xl font-bold text-ink">{{ ev.title }}</h3>
                            <p class="text-xs text-graphite mt-0.5">{{ ev.venue }}<template v-if="ev.city">, {{ ev.city }}</template></p>
                        </div>

                        <RouterLink v-if="ev.status === 'approved'" :to="`/events/${ev.id}`" class="px-4 py-2 rounded-full bg-ink text-paper text-xs font-bold">
                            View Live →
                        </RouterLink>
                    </div>
                </div>

                <PaginationBar :meta="meta" label="submissions" @change="loadSubmissions" />
            </section>
        </div>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import PaginationBar from '../components/PaginationBar.vue';
import { api, formatDate, notify } from '../services/api';

const categories = ['Conference', 'Live Music', 'Workshop', 'Tech & AI', 'Arts & Culture'];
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
    description: '',
    ticket_types: [{ name: 'General Admission', price: 1000, capacity: 50 }],
});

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
        await api('/api/events', {
            method: 'POST',
            body: JSON.stringify(form),
        });
        notify('Event submitted! Waiting for organizer approval.');
        form.title = '';
        form.venue = '';
        form.description = '';
        await loadSubmissions(1);
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        submitting.value = false;
    }
}

onMounted(() => loadSubmissions(1));
</script>
