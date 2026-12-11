<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Executive Dark Organizer Studio Header -->
        <div class="bg-editorial-dark text-paper rounded-3xl p-6 sm:p-9 mb-8 border border-white/10 shadow-xl">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 font-mono text-[10px] uppercase tracking-widest text-amber-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-vermilion"></span> Executive Control Center
                    </div>
                    <h1 class="font-display text-3xl sm:text-4xl font-bold text-white tracking-tight">Organizer Studio</h1>
                    <p class="text-sm text-neutral-300 max-w-2xl">
                        Manage event inventory, promo campaigns, attendee broadcasts, CSV exports, and live gate telemetry.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <RouterLink to="/scanner" class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/20 text-xs font-bold text-paper transition">
                        Gate QR Terminal
                    </RouterLink>
                    <button
                        type="button"
                        @click="activeWorkspace = activeWorkspace === 'create' ? 'portfolio' : 'create'"
                        class="px-5 py-2.5 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-xs shadow-lg shadow-vermilion/25 transition cursor-pointer"
                    >
                        {{ activeWorkspace === 'create' ? '← Back to Portfolio' : '+ Publish New Event' }}
                    </button>
                </div>
            </div>

            <!-- Executive KPI Strip Inside Dark Header -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mt-7 pt-6 border-t border-white/10">
                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">Hosted Events</div>
                    <div class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">{{ stats.events_count }}</div>
                </div>

                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="flex items-center justify-between">
                        <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">Seat Velocity</div>
                        <span class="font-mono text-[10px] font-bold text-amber-300">{{ capacityFillRate }}%</span>
                    </div>
                    <div class="font-display text-2xl sm:text-3xl font-bold text-white mt-1">
                        {{ stats.total_sold }} <span class="text-sm font-normal text-neutral-400">/ {{ stats.total_capacity }}</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-white/10 overflow-hidden mt-2">
                        <div class="h-full rounded-full bg-amber-300 transition-all" :style="{ width: capacityFillRate + '%' }"></div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">Gross Box Office</div>
                    <div class="font-display text-2xl sm:text-3xl font-bold text-vermilion mt-1">{{ formatMoney(stats.gross_revenue) }}</div>
                </div>

                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="flex items-center justify-between">
                        <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">Gate Check-Ins</div>
                        <span class="inline-flex items-center gap-1 font-mono text-[10px] text-emerald-300 font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> LIVE
                        </span>
                    </div>
                    <div class="font-display text-2xl sm:text-3xl font-bold text-emerald-400 mt-1">
                        {{ stats.checked_in_count }}
                        <span class="text-xs font-mono font-normal text-neutral-400">({{ checkInRate }}%)</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-white/10 overflow-hidden mt-2">
                        <div class="h-full rounded-full bg-emerald-400 transition-all" :style="{ width: checkInRate + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Workspace Tabs -->
        <div class="flex items-center gap-2 border-b border-line pb-4 mb-8 overflow-x-auto">
            <button
                type="button"
                @click="activeWorkspace = 'portfolio'"
                :class="[
                    'px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer shrink-0',
                    activeWorkspace === 'portfolio' ? 'bg-ink text-paper shadow-xs' : 'bg-ivory border border-line text-graphite hover:text-ink',
                ]"
            >
                Hosted Schedule ({{ eventsMeta.total }})
            </button>
            <button
                type="button"
                @click="activeWorkspace = 'create'"
                :class="[
                    'px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer shrink-0',
                    activeWorkspace === 'create' ? 'bg-ink text-paper shadow-xs' : 'bg-ivory border border-line text-graphite hover:text-ink',
                ]"
            >
                Publish Event Builder
            </button>
            <button
                type="button"
                @click="activeWorkspace = 'moderation'"
                :class="[
                    'px-4 py-2 rounded-full text-xs font-bold transition cursor-pointer shrink-0 flex items-center gap-2',
                    activeWorkspace === 'moderation' ? 'bg-ink text-paper shadow-xs' : 'bg-ivory border border-line text-graphite hover:text-ink',
                ]"
            >
                <span>Community Approvals</span>
                <span v-if="pendingMeta.total > 0" class="px-1.5 py-0.5 rounded-full bg-vermilion text-white font-mono text-[10px] leading-none">
                    {{ pendingMeta.total }}
                </span>
            </button>
        </div>

        <!-- TAB 1: COMMUNITY APPROVALS -->
        <section v-if="activeWorkspace === 'moderation'" class="space-y-4">
            <div v-if="!pendingEvents.length" class="card-elevated rounded-3xl p-14 text-center">
                <h3 class="font-display text-xl font-bold text-ink mb-1">No pending proposals</h3>
                <p class="text-sm text-graphite">All community-submitted event proposals have been reviewed.</p>
            </div>
            <div v-else class="grid md:grid-cols-2 gap-5">
                <div v-for="pe in pendingEvents" :key="pe.id" class="card-elevated rounded-3xl p-6 flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 font-mono text-[10px] font-bold uppercase">Pending Review</span>
                            <span class="font-mono text-xs text-graphite">{{ formatDate(pe.starts_at) }}</span>
                        </div>
                        <h3 class="font-display text-xl font-bold text-ink">{{ pe.title }}</h3>
                        <p class="text-xs text-graphite mt-1">
                            Submitted by <strong class="text-ink">{{ pe.organizer?.name }}</strong> • {{ pe.venue }}<template v-if="pe.city">, {{ pe.city }}</template>
                        </p>
                        <p v-if="pe.description" class="text-xs text-graphite mt-3 line-clamp-2">{{ pe.description }}</p>
                    </div>
                    <div class="flex items-center gap-2.5 pt-3 border-t border-line">
                        <button type="button" @click="moderateEvent(pe.id, 'approve')" class="flex-1 py-2.5 rounded-xl bg-forest hover:bg-emerald-800 text-white font-display font-bold text-xs cursor-pointer">
                            Approve &amp; Publish
                        </button>
                        <button type="button" @click="moderateEvent(pe.id, 'reject')" class="flex-1 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-display font-bold text-xs cursor-pointer">
                            Reject
                        </button>
                    </div>
                </div>
            </div>
            <PaginationBar :meta="pendingMeta" label="pending requests" @change="loadPending" />
        </section>

        <!-- TAB 2: PUBLISH NEW EVENT BUILDER -->
        <section v-else-if="activeWorkspace === 'create'" class="card-elevated rounded-3xl p-6 sm:p-8 max-w-3xl">
            <h2 class="font-display text-2xl font-bold text-ink mb-1">Publish New Experience</h2>
            <p class="text-sm text-graphite mb-6">Configure event schedule, artwork, and ticket tiers in one transaction.</p>

            <form @submit.prevent="publishEvent" class="space-y-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Event Title</label>
                    <input v-model="form.title" type="text" required placeholder="e.g. Lahore AI & Cloud Summit 2027" class="input-pro">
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
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Venue Name</label>
                        <input v-model="form.venue" type="text" required placeholder="Alhamra Hall 1" class="input-pro">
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

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Cover Artwork URL (Optional)</label>
                    <input v-model="form.image_url" type="url" placeholder="https://images.unsplash.com/..." class="input-pro">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Description</label>
                    <textarea v-model="form.description" rows="3" placeholder="Highlight speakers, lineup, and schedule..." class="input-pro"></textarea>
                </div>

                <div class="pt-4 border-t border-line">
                    <div class="flex items-center justify-between mb-3">
                        <label class="text-xs font-bold uppercase tracking-wider text-ink">Ticket Tiers</label>
                        <button type="button" @click="addTierRow" class="text-xs font-bold text-vermilion hover:underline cursor-pointer">
                            + Add Another Tier
                        </button>
                    </div>

                    <div class="space-y-2.5">
                        <div v-for="(tier, idx) in form.ticket_types" :key="idx" class="grid grid-cols-12 gap-2.5 items-center bg-paper p-3 rounded-2xl border border-line">
                            <input v-model="tier.name" type="text" required placeholder="Tier Name (e.g. VIP)" class="col-span-5 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                            <input v-model.number="tier.price" type="number" min="0" required placeholder="Price (PKR)" class="col-span-3 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                            <input v-model.number="tier.capacity" type="number" min="1" required placeholder="Capacity" class="col-span-3 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                            <button v-if="form.ticket_types.length > 1" type="button" @click="form.ticket_types.splice(idx, 1)" class="col-span-1 text-center text-rose-600 font-bold text-base cursor-pointer">
                                &times;
                            </button>
                        </div>
                    </div>
                </div>

                <button :disabled="creating" type="submit"
                    class="w-full py-4 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition disabled:opacity-60 cursor-pointer shadow-sm">
                    {{ creating ? 'Publishing to Live Calendar...' : 'Publish Event & Ticket Tiers →' }}
                </button>
            </form>
        </section>

        <!-- TAB 3: HOSTED SCHEDULE PORTFOLIO -->
        <section v-else class="space-y-5">
            <!-- Quick Moderation Alert Banner -->
            <div v-if="pendingMeta.total > 0" class="p-4 rounded-2xl bg-amber-50 border border-amber-300 flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs text-amber-950 font-medium">
                    <strong>{{ pendingMeta.total }}</strong> community event proposal(s) waiting for your approval.
                </div>
                <button type="button" @click="activeWorkspace = 'moderation'" class="px-4 py-1.5 rounded-full bg-ink text-paper text-xs font-bold cursor-pointer">
                    Review Proposals →
                </button>
            </div>

            <div v-if="loading" class="space-y-4">
                <div v-for="n in 3" :key="n" class="card-elevated rounded-3xl h-48 animate-pulse"></div>
            </div>

            <div v-else-if="!myEvents.length" class="card-elevated rounded-3xl p-16 text-center">
                <h3 class="font-display text-2xl font-bold text-ink mb-2">No hosted events yet</h3>
                <p class="text-sm text-graphite mb-6">Launch your first conference, concert, or workshop in seconds.</p>
                <button type="button" @click="activeWorkspace = 'create'" class="px-6 py-3 rounded-full bg-vermilion text-white font-display font-bold text-xs cursor-pointer">
                    + Publish First Event
                </button>
            </div>

            <div v-else class="space-y-5">
                <div v-for="(ev, idx) in myEvents" :key="ev.id" class="card-elevated rounded-3xl p-6 space-y-5">
                    <!-- Event Top Row -->
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <img :src="eventCover(ev, idx)" :alt="ev.title" class="w-20 h-20 rounded-2xl object-cover bg-sand shrink-0 hidden sm:block">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                                    <span class="px-2.5 py-0.5 rounded-full bg-paper border border-line text-ink font-mono text-[10px] font-bold uppercase">{{ ev.category || 'Conference' }}</span>
                                    <span class="font-mono text-xs text-graphite">{{ formatDate(ev.starts_at) }}</span>
                                    <span class="font-mono text-xs text-forest font-semibold">• {{ ev.checked_in_count || 0 }} checked in</span>
                                </div>
                                <RouterLink :to="`/events/${ev.id}`" class="font-display text-xl font-bold text-ink hover:text-vermilion transition">
                                    {{ ev.title }}
                                </RouterLink>
                                <div class="text-xs text-graphite mt-0.5">{{ ev.venue }}<template v-if="ev.city">, {{ ev.city }}</template></div>
                            </div>
                        </div>

                        <!-- Clean Action Pill Toolbar -->
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                @click="togglePanel(ev.id, 'tiers')"
                                :class="['px-3.5 py-1.5 rounded-full border text-xs font-bold transition cursor-pointer', openPanel[ev.id] === 'tiers' ? 'bg-ink text-paper border-ink' : 'bg-paper hover:bg-sand border-line text-ink']"
                            >
                                + Add Tier
                            </button>
                            <button
                                type="button"
                                @click="togglePanel(ev.id, 'promos')"
                                :class="['px-3.5 py-1.5 rounded-full border text-xs font-bold transition cursor-pointer', openPanel[ev.id] === 'promos' ? 'bg-ink text-paper border-ink' : 'bg-paper hover:bg-sand border-line text-ink']"
                            >
                                Promo Codes ({{ (ev.promo_codes || []).length }})
                            </button>
                            <button type="button" @click="openAttendeesModal(ev)"
                                class="px-3.5 py-1.5 rounded-full bg-paper hover:bg-sand border border-line text-xs font-bold text-ink cursor-pointer">
                                Attendees &amp; Refunds
                            </button>
                            <button type="button" @click="exportCsv(ev)"
                                class="px-3.5 py-1.5 rounded-full bg-paper hover:bg-sand border border-line text-xs font-bold text-ink cursor-pointer">
                                CSV ↓
                            </button>
                            <button type="button" @click="openBroadcastModal(ev)"
                                class="px-3.5 py-1.5 rounded-full bg-vermilion-soft hover:bg-vermilion hover:text-white text-vermilion border border-vermilion/20 text-xs font-bold transition cursor-pointer">
                                Broadcast
                            </button>
                            <button type="button" @click="askRemoveEvent(ev)"
                                class="px-3 py-1.5 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold cursor-pointer">
                                Delete
                            </button>
                        </div>
                    </div>

                    <!-- Ticket Tiers Visual Progress Grid -->
                    <div class="grid sm:grid-cols-2 gap-3 pt-4 border-t border-line">
                        <div v-for="tt in (ev.ticket_types || [])" :key="tt.id" class="p-3.5 rounded-2xl bg-paper border border-line space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-ink">{{ tt.name }} <span class="font-mono font-normal text-graphite">({{ formatMoney(tt.price) }})</span></span>
                                <span class="font-mono font-bold text-ink">{{ tt.sold_count }} / {{ tt.capacity }}</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-sand overflow-hidden">
                                <div class="h-full rounded-full bg-ink" :style="{ width: Math.min(100, Math.round((tt.sold_count / Math.max(1, tt.capacity)) * 100)) + '%' }"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Collapsible Panel: Add Ticket Tier -->
                    <form v-if="openPanel[ev.id] === 'tiers'" @submit.prevent="addSingleTier(ev.id)" class="p-4 rounded-2xl bg-paper border border-line flex flex-wrap gap-2.5 items-center">
                        <input v-model="extraTier[ev.id].name" type="text" required placeholder="New tier name (e.g. Late Bird)" class="flex-1 min-w-[160px] px-3.5 py-2 rounded-xl bg-ivory border border-line text-xs">
                        <input v-model.number="extraTier[ev.id].price" type="number" min="0" required placeholder="Price (PKR)" class="w-28 px-3.5 py-2 rounded-xl bg-ivory border border-line text-xs">
                        <input v-model.number="extraTier[ev.id].capacity" type="number" min="1" required placeholder="Capacity" class="w-28 px-3.5 py-2 rounded-xl bg-ivory border border-line text-xs">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-ink hover:bg-vermilion text-paper text-xs font-bold transition cursor-pointer">
                            Save Tier
                        </button>
                    </form>

                    <!-- Collapsible Panel: Promo Codes Manager -->
                    <div v-if="openPanel[ev.id] === 'promos'" class="p-4 rounded-2xl bg-paper border border-line space-y-3">
                        <div v-if="(ev.promo_codes || []).length" class="flex flex-wrap gap-2">
                            <div
                                v-for="pc in ev.promo_codes"
                                :key="pc.id"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-ivory border border-line text-ink font-mono text-xs shadow-2xs"
                            >
                                <strong class="text-vermilion">{{ pc.code }}</strong>
                                <span>{{ pc.discount_type === 'percent' ? `${pc.discount_value}% OFF` : `${formatMoney(pc.discount_value)} OFF` }}</span>
                                <span class="text-graphite">({{ pc.used_count }}/{{ pc.max_uses ?? '∞' }})</span>
                                <button type="button" @click="deletePromo(ev.id, pc.id)" class="text-rose-600 hover:text-rose-800 font-bold ml-1 cursor-pointer">&times;</button>
                            </div>
                        </div>
                        <p v-else class="text-xs text-graphite">No promo codes created for this event yet.</p>

                        <form @submit.prevent="createPromo(ev.id)" class="flex flex-wrap gap-2 items-center">
                            <input v-model="promoForm[ev.id].code" type="text" required placeholder="SAVE20" class="w-32 px-3 py-2 rounded-xl bg-ivory border border-line font-mono text-xs uppercase">
                            <select v-model="promoForm[ev.id].discount_type" class="px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                                <option value="percent">% Discount</option>
                                <option value="fixed">PKR Fixed</option>
                            </select>
                            <input v-model.number="promoForm[ev.id].discount_value" type="number" min="1" step="0.01" required placeholder="Value" class="w-24 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                            <input v-model.number="promoForm[ev.id].max_uses" type="number" min="1" placeholder="Max uses" class="w-28 px-3 py-2 rounded-xl bg-ivory border border-line text-xs">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-ink hover:bg-vermilion text-paper text-xs font-bold transition cursor-pointer">
                                + Create Code
                            </button>
                        </form>
                    </div>
                </div>

                <PaginationBar :meta="eventsMeta" label="hosted events" @change="loadStudio" />
            </div>
        </section>

        <!-- Attendees & Refunds Modal -->
        <div v-if="attendeesModalEvent" @click="attendeesModalEvent = null" class="fixed inset-0 z-50 bg-ink/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div @click.stop class="bg-ivory border border-line rounded-3xl max-w-3xl w-full max-h-[85vh] overflow-y-auto p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-line pb-4">
                    <div>
                        <div class="font-mono text-[10px] uppercase text-vermilion font-bold">Attendee Roster &amp; Refunds</div>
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
                                @click="askOrganizerRefund(bk)"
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
                        <div class="font-mono text-[10px] uppercase text-vermilion font-bold">Attendee Announcement</div>
                        <h3 class="font-display text-xl font-bold text-ink">{{ broadcastModalEvent.title }}</h3>
                    </div>
                    <button type="button" @click="broadcastModalEvent = null" class="w-9 h-9 rounded-full bg-paper border border-line font-bold cursor-pointer">&times;</button>
                </div>

                <form @submit.prevent="sendBroadcast" class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Email Subject</label>
                        <input v-model="broadcastForm.subject" type="text" required placeholder="e.g. Doors open at 6:30 PM!" class="input-pro">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Message to All Confirmed Attendees</label>
                        <textarea v-model="broadcastForm.message" rows="5" required placeholder="Share parking info, gate updates, or schedule changes..." class="input-pro"></textarea>
                    </div>
                    <button :disabled="broadcastBusy" type="submit"
                        class="w-full py-3.5 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition disabled:opacity-60 cursor-pointer">
                        {{ broadcastBusy ? 'Sending Broadcast...' : 'Send Email Broadcast →' }}
                    </button>
                </form>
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
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import ConfirmModal from '../components/ConfirmModal.vue';
import PaginationBar from '../components/PaginationBar.vue';
import { api, authStore, eventCover, formatDate, formatMoney, notify } from '../services/api';
import { getEcho } from '../services/echo';

const categories = ['Conference', 'Live Music', 'Workshop', 'Tech & AI', 'Arts & Culture'];

const activeWorkspace = ref('portfolio');
const loading = ref(true);
const creating = ref(false);
const myEvents = ref([]);
const eventsMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });
const pendingEvents = ref([]);
const pendingMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });

const openPanel = reactive({});
const extraTier = reactive({});
const promoForm = reactive({});

const stats = reactive({
    events_count: 0,
    total_capacity: 0,
    total_sold: 0,
    gross_revenue: 0,
    checked_in_count: 0,
});

const capacityFillRate = computed(() => {
    if (!stats.total_capacity) return 0;
    return Math.min(100, Math.round((stats.total_sold / stats.total_capacity) * 100));
});

const checkInRate = computed(() => {
    if (!stats.total_sold) return 0;
    return Math.min(100, Math.round((stats.checked_in_count / stats.total_sold) * 100));
});

const attendeesModalEvent = ref(null);
const attendeesLoading = ref(false);
const eventAttendees = ref([]);
const attendeesMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });

const broadcastModalEvent = ref(null);
const broadcastBusy = ref(false);
const broadcastForm = reactive({ subject: '', message: '' });

const confirmState = reactive({
    open: false,
    title: '',
    message: '',
    label: '',
    danger: true,
    onConfirm: null,
});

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

function togglePanel(eventId, panel) {
    openPanel[eventId] = openPanel[eventId] === panel ? null : panel;
}

function addTierRow() {
    form.ticket_types.push({ name: '', price: 1000, capacity: 50 });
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

async function loadStudio(page = 1) {
    loading.value = true;
    try {
        const res = await api(`/api/organizer/events?page=${page}&per_page=4`);
        Object.assign(stats, res.stats || {});
        const paged = res.events || {};
        const items = Array.isArray(paged) ? paged : (Array.isArray(paged.data) ? paged.data : []);
        myEvents.value = items;
        eventsMeta.value = {
            current_page: paged.current_page || 1,
            last_page: paged.last_page || 1,
            total: paged.total || items.length,
            from: paged.from || 0,
            to: paged.to || 0,
        };
        for (const ev of items) {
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
        pendingEvents.value = Array.isArray(res.data) ? res.data : [];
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
        await Promise.all([loadStudio(eventsMeta.value.current_page), loadPending(1)]);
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
        activeWorkspace.value = 'portfolio';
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
        openPanel[eventId] = null;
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

function askOrganizerRefund(bk) {
    confirmState.title = `Refund ${bk.user?.name || 'Attendee'}?`;
    confirmState.message = `Order #SP-${String(bk.id).padStart(4, '0')} (${formatMoney(bk.total_amount)}) will be refunded and seats offered to the waitlist.`;
    confirmState.label = 'Confirm Refund';
    confirmState.danger = false;
    confirmState.onConfirm = async () => {
        const res = await api(`/api/bookings/${bk.id}/refund`, { method: 'POST' });
        notify(res.message || 'Refund issued.');
        await Promise.all([loadEventAttendees(attendeesMeta.value.current_page), loadStudio(eventsMeta.value.current_page)]);
    };
    confirmState.open = true;
}

function askRemoveEvent(ev) {
    confirmState.title = `Delete "${ev.title}"?`;
    confirmState.message = 'This event and its ticket tiers will be permanently removed from the calendar.';
    confirmState.label = 'Delete Event';
    confirmState.danger = true;
    confirmState.onConfirm = async () => {
        await api(`/api/events/${ev.id}`, { method: 'DELETE' });
        notify('Event deleted.');
        await loadStudio(eventsMeta.value.current_page);
    };
    confirmState.open = true;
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
        notify(res.message || 'Broadcast sent!');
        broadcastModalEvent.value = null;
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        broadcastBusy.value = false;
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
