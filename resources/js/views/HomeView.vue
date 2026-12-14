<template>
    <div>
        <!-- Architectural Editorial Hero + Featured Spotlight -->
        <section class="border-b border-line bg-editorial-dark text-paper">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
                <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                    <div class="lg:col-span-6 space-y-6">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/8 border border-white/15 font-mono text-[11px] uppercase tracking-widest text-amber-200">
                            <span class="w-2 h-2 rounded-full bg-vermilion animate-pulse"></span> Curated Live Schedule &amp; Box Office
                        </div>

                        <h1 class="font-display text-4xl sm:text-5xl lg:text-[56px] font-bold leading-[1.05] tracking-tight">
                            Discover remarkable <span class="text-vermilion">live</span> experiences.
                        </h1>

                        <p class="text-neutral-300 text-base sm:text-lg leading-relaxed max-w-xl">
                            Explore upcoming conferences, concerts, and workshops in Schedule, Grid, or Monthly Calendar view — with Stripe verified checkout and instant QR entry passes.
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <a href="#calendar-hub" class="px-6 py-3.5 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition shadow-lg shadow-vermilion/25 flex items-center gap-2">
                                <span>Explore Calendar</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            </a>
                            <RouterLink :to="authStore.user?.role === 'organizer' ? '/organizer' : '/host-event'" class="px-6 py-3.5 rounded-full bg-white/8 hover:bg-white/15 border border-white/20 text-paper font-display font-bold text-sm transition">
                                Host an Event
                            </RouterLink>
                        </div>

                        <!-- Platform Trust Strip -->
                        <div class="pt-4 grid grid-cols-3 gap-4 border-t border-white/10 max-w-lg">
                            <div>
                                <div class="font-display font-bold text-lg text-white">100%</div>
                                <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">QR Gate Verified</div>
                            </div>
                            <div>
                                <div class="font-display font-bold text-lg text-white">Instant</div>
                                <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">PDF &amp; Email Pass</div>
                            </div>
                            <div>
                                <div class="font-display font-bold text-lg text-white">Auto</div>
                                <div class="font-mono text-[10px] uppercase tracking-wider text-neutral-400">Sold-Out Waitlist</div>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Event Spotlight Card -->
                    <div class="lg:col-span-6">
                        <div v-if="!spotlightEvent" class="rounded-3xl bg-white/5 border border-white/10 h-80 animate-pulse"></div>
                        <div
                            v-else
                            @click="activeDrawerEvent = spotlightEvent"
                            class="cursor-pointer group rounded-3xl bg-[#181816] border border-white/15 overflow-hidden shadow-2xl hover:border-vermilion/60 transition duration-300"
                        >
                            <div class="relative h-60 overflow-hidden">
                                <img :src="eventCover(spotlightEvent, 0)" :alt="spotlightEvent.title" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#181816] via-[#181816]/25 to-black/30"></div>
                                <div class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-vermilion text-white font-mono text-[10px] font-bold uppercase tracking-widest shadow-md">
                                    <span>★</span> Featured Flagship
                                </div>
                                <div class="absolute top-4 right-4 bg-paper text-ink rounded-2xl px-3.5 py-2 text-center shadow-lg">
                                    <div class="font-mono text-[10px] font-bold text-vermilion">{{ shortMonth(spotlightEvent.starts_at) }}</div>
                                    <div class="font-display text-xl font-bold leading-none mt-0.5">{{ dayNum(spotlightEvent.starts_at) }}</div>
                                </div>
                            </div>
                            <div class="p-6 space-y-4">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2 text-xs font-mono text-neutral-400 mb-2">
                                        <span class="text-amber-300 font-semibold">{{ spotlightEvent.category || 'Conference' }}</span>
                                        <span>•</span>
                                        <span>{{ spotlightEvent.venue }}<template v-if="spotlightEvent.city">, {{ spotlightEvent.city }}</template></span>
                                    </div>
                                    <h3 class="font-display text-2xl font-bold text-white group-hover:text-vermilion transition leading-snug">
                                        {{ spotlightEvent.title }}
                                    </h3>
                                </div>

                                <div class="flex items-center justify-between pt-4 border-t border-white/10">
                                    <div>
                                        <div class="font-mono text-[10px] uppercase text-neutral-400">Entry Passes</div>
                                        <div class="font-mono text-base font-bold text-white">{{ statsFor(spotlightEvent).minPriceLabel }}</div>
                                    </div>
                                    <RouterLink
                                        :to="`/events/${spotlightEvent.id}`"
                                        @click.stop
                                        class="px-5 py-2.5 rounded-full bg-paper text-ink group-hover:bg-vermilion group-hover:text-white font-display font-bold text-xs transition"
                                    >
                                        Reserve Seats →
                                    </RouterLink>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Interactive Event Calendar Hub -->
        <section id="calendar-hub" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <!-- Control Console -->
            <div class="card-elevated rounded-3xl p-5 sm:p-6 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-5 border-b border-line">
                    <div>
                        <div class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold">Interactive Directory</div>
                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-0.5">Upcoming Events Schedule</h2>
                    </div>

                    <!-- 3-View Switcher with Crisp Icons -->
                    <div class="inline-flex items-center bg-paper border border-line rounded-2xl p-1 self-start lg:self-auto">
                        <button
                            type="button"
                            @click="viewMode = 'list'"
                            :class="[
                                'px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition cursor-pointer',
                                viewMode === 'list' ? 'bg-ink text-paper shadow-sm' : 'text-graphite hover:text-ink',
                            ]"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            <span>Schedule</span>
                        </button>
                        <button
                            type="button"
                            @click="viewMode = 'grid'"
                            :class="[
                                'px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition cursor-pointer',
                                viewMode === 'grid' ? 'bg-ink text-paper shadow-sm' : 'text-graphite hover:text-ink',
                            ]"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span>Grid Cards</span>
                        </button>
                        <button
                            type="button"
                            @click="viewMode = 'calendar'"
                            :class="[
                                'px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition cursor-pointer',
                                viewMode === 'calendar' ? 'bg-ink text-paper shadow-sm' : 'text-graphite hover:text-ink',
                            ]"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Month Calendar</span>
                        </button>
                    </div>
                </div>

                <!-- Search & Filters -->
                <div class="pt-5 space-y-4">
                    <div class="grid sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-7 relative">
                            <svg class="w-4 h-4 text-graphite absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input
                                v-model="searchQuery"
                                @input="debouncedFilter"
                                type="text"
                                placeholder="Search event titles, venues, or cities..."
                                class="input-pro !pl-11 !pr-9"
                            >
                            <button
                                v-if="searchQuery"
                                type="button"
                                @click="searchQuery = ''; fetchEvents(1)"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-graphite hover:text-ink font-bold cursor-pointer"
                            >
                                &times;
                            </button>
                        </div>

                        <div class="sm:col-span-3">
                            <select v-model="selectedCity" @change="fetchEvents(1)" class="input-pro font-semibold">
                                <option value="All">All Cities</option>
                                <option value="Lahore">Lahore</option>
                                <option value="Karachi">Karachi</option>
                                <option value="Islamabad">Islamabad</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <button
                                type="button"
                                @click="resetFilters"
                                class="w-full h-full px-4 py-2.5 rounded-2xl border border-line bg-paper hover:bg-sand text-xs font-mono uppercase tracking-wider font-bold text-ink transition cursor-pointer"
                            >
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Category Filter Pills -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        <button
                            v-for="cat in categories"
                            :key="cat"
                            type="button"
                            @click="selectCategory(cat)"
                            :class="[
                                'shrink-0 px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer',
                                selectedCategory === cat
                                    ? 'bg-ink text-paper border-ink shadow-xs'
                                    : 'bg-paper text-graphite border-line hover:border-ink hover:text-ink',
                            ]"
                        >
                            {{ cat === 'All' ? 'All Experiences' : cat }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Results Summary Strip -->
            <div class="flex items-center justify-between mb-5 px-1">
                <div class="font-mono text-xs uppercase tracking-wider text-graphite font-semibold">
                    {{ loading ? 'Refreshing directory...' : `${pagination.total} ${pagination.total === 1 ? 'Event' : 'Events'} Found` }}
                </div>
                <div class="font-mono text-xs text-graphite hidden sm:block">
                    Click any card for instant preview or open full box office
                </div>
            </div>

            <!-- Skeleton Loader State -->
            <div v-if="loading" class="space-y-4">
                <div v-for="n in 3" :key="n" class="card-elevated rounded-3xl p-5 flex items-center gap-5 animate-pulse">
                    <div class="w-20 h-24 rounded-2xl bg-sand shrink-0"></div>
                    <div class="w-44 h-24 rounded-2xl bg-sand shrink-0 hidden md:block"></div>
                    <div class="flex-1 space-y-3">
                        <div class="w-32 h-4 rounded bg-sand"></div>
                        <div class="w-3/4 h-6 rounded bg-sand"></div>
                        <div class="w-1/2 h-4 rounded bg-sand"></div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else-if="events.length === 0" class="card-elevated rounded-3xl p-14 text-center">
                <div class="w-12 h-12 rounded-2xl bg-paper border border-line mx-auto flex items-center justify-center mb-4 text-graphite">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h3 class="font-display text-xl font-bold text-ink mb-1">No matching events scheduled</h3>
                <p class="text-sm text-graphite mb-6">Try clearing active filters or browsing all locations.</p>
                <button type="button" @click="resetFilters" class="px-5 py-2.5 rounded-full bg-ink text-paper text-xs font-bold uppercase tracking-wider cursor-pointer">
                    Clear All Filters
                </button>
            </div>

            <!-- VIEW 1: SCHEDULE LIST (Grouped by Month) -->
            <div v-else-if="viewMode === 'list'" class="space-y-10">
                <div v-for="group in groupedByMonth" :key="group.label">
                    <div class="flex items-center gap-4 mb-4">
                        <h3 class="font-display text-sm sm:text-base font-bold uppercase tracking-wider text-ink bg-ivory px-4 py-1.5 rounded-full border border-line shadow-2xs">
                            {{ group.label }}
                        </h3>
                        <div class="h-px bg-line flex-1"></div>
                        <span class="font-mono text-xs text-graphite">{{ group.items.length }} {{ group.items.length === 1 ? 'event' : 'events' }}</span>
                    </div>

                    <div class="space-y-3.5">
                        <article
                            v-for="(ev, idx) in group.items"
                            :key="ev.id"
                            @click="activeDrawerEvent = ev"
                            class="cursor-pointer group card-elevated hover:border-ink rounded-3xl p-4 sm:p-5 hover:-translate-y-0.5 transition duration-200 flex flex-col md:flex-row md:items-center gap-5"
                        >
                            <div class="flex md:flex-col items-center justify-center md:w-20 shrink-0 bg-paper border border-line rounded-2xl px-4 py-3 text-center gap-2 md:gap-0">
                                <span class="font-mono text-[11px] font-bold text-vermilion">{{ shortWeekday(ev.starts_at) }}</span>
                                <span class="font-display text-2xl sm:text-3xl font-bold text-ink leading-none my-0.5">{{ dayNum(ev.starts_at) }}</span>
                                <span class="font-mono text-[10px] uppercase text-graphite">{{ shortMonth(ev.starts_at) }}</span>
                            </div>

                            <div class="w-full md:w-44 h-40 md:h-28 rounded-2xl overflow-hidden shrink-0 bg-sand">
                                <img :src="eventCover(ev, idx)" :alt="ev.title" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2 mb-2">
                                    <span :class="['px-2.5 py-0.5 rounded-full text-[11px] font-bold border', categoryStyle(ev.category)]">
                                        {{ ev.category || 'Conference' }}
                                    </span>
                                    <span class="font-mono text-xs text-graphite flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-graphite" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ formatTime(ev.starts_at) }} – {{ formatTime(ev.ends_at) }}
                                    </span>
                                    <span v-if="statsFor(ev).soldPct >= 75 && !statsFor(ev).soldOut" class="px-2 py-0.5 rounded-full bg-vermilion-soft text-vermilion font-mono text-[10px] font-bold">
                                        SELLING FAST
                                    </span>
                                </div>

                                <h4 class="font-display text-xl font-bold text-ink group-hover:text-vermilion transition truncate">
                                    {{ ev.title }}
                                </h4>

                                <p class="text-sm text-graphite mt-1 flex items-center gap-1.5 truncate">
                                    <svg class="w-4 h-4 text-vermilion shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="truncate">{{ ev.venue }}<template v-if="ev.city">, {{ ev.city }}</template></span>
                                </p>
                            </div>

                            <div class="flex md:flex-col items-center md:items-end justify-between gap-3 pt-3 md:pt-0 border-t md:border-t-0 border-line shrink-0">
                                <div class="md:text-right">
                                    <div class="font-mono text-sm font-bold text-ink">{{ statsFor(ev).minPriceLabel }}</div>
                                    <div class="font-mono text-[11px] text-graphite">
                                        {{ statsFor(ev).soldOut ? 'Waitlist open' : `${statsFor(ev).totalLeft} seats open` }}
                                    </div>
                                </div>
                                <RouterLink
                                    :to="`/events/${ev.id}`"
                                    @click.stop
                                    class="px-5 py-2.5 rounded-full font-display font-bold text-xs bg-ink group-hover:bg-vermilion text-paper transition shadow-2xs"
                                >
                                    {{ statsFor(ev).soldOut ? 'Join Waitlist →' : 'Get Tickets →' }}
                                </RouterLink>
                            </div>
                        </article>
                    </div>
                </div>
            </div>

            <!-- VIEW 2: GRID CARDS -->
            <div v-else-if="viewMode === 'grid'" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <article
                    v-for="(ev, idx) in events"
                    :key="ev.id"
                    @click="activeDrawerEvent = ev"
                    class="cursor-pointer group card-elevated hover:border-ink rounded-3xl overflow-hidden hover:-translate-y-1 transition duration-200 flex flex-col justify-between"
                >
                    <div>
                        <div class="relative h-52 bg-sand overflow-hidden">
                            <img :src="eventCover(ev, idx)" :alt="ev.title" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <span :class="['absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-[11px] font-bold border backdrop-blur-md', categoryStyle(ev.category)]">
                                {{ ev.category || 'Conference' }}
                            </span>
                            <div class="absolute top-3.5 right-3.5 bg-ivory/95 border border-line rounded-2xl px-3 py-1.5 text-center shadow-md">
                                <div class="font-mono text-[10px] font-bold text-vermilion leading-none">{{ shortMonth(ev.starts_at) }}</div>
                                <div class="font-display text-lg font-bold text-ink leading-tight">{{ dayNum(ev.starts_at) }}</div>
                            </div>
                        </div>

                        <div class="p-5">
                            <div class="font-mono text-[11px] text-graphite mb-1.5">{{ formatDate(ev.starts_at) }} • {{ formatTime(ev.starts_at) }}</div>
                            <h3 class="font-display text-xl font-bold text-ink group-hover:text-vermilion transition line-clamp-2 mb-2">{{ ev.title }}</h3>
                            <p class="text-xs text-graphite truncate mb-4 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-vermilion shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                <span class="truncate">{{ ev.venue }}<template v-if="ev.city">, {{ ev.city }}</template></span>
                            </p>

                            <div class="space-y-1.5">
                                <div class="flex justify-between font-mono text-[10px] text-graphite">
                                    <span>{{ statsFor(ev).soldPct }}% RESERVED</span>
                                    <span>{{ statsFor(ev).soldOut ? 'WAITLIST' : `${statsFor(ev).totalLeft} LEFT` }}</span>
                                </div>
                                <div class="h-1.5 rounded-full bg-sand overflow-hidden">
                                    <div :class="['h-full rounded-full transition-all', statsFor(ev).soldPct > 80 ? 'bg-vermilion' : 'bg-ink']" :style="{ width: statsFor(ev).soldPct + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-4 bg-paper/70 border-t border-line flex items-center justify-between">
                        <div>
                            <span class="font-mono text-[10px] uppercase text-graphite block">Passes</span>
                            <span class="font-mono text-sm font-bold text-ink">{{ statsFor(ev).minPriceLabel }}</span>
                        </div>
                        <RouterLink :to="`/events/${ev.id}`" @click.stop
                            class="px-4 py-2 rounded-full bg-ink group-hover:bg-vermilion text-paper font-display font-bold text-xs transition">
                            {{ statsFor(ev).soldOut ? 'Waitlist →' : 'Tickets →' }}
                        </RouterLink>
                    </div>
                </article>
            </div>

            <!-- VIEW 3: INTERACTIVE MONTHLY CALENDAR -->
            <div v-else class="card-elevated rounded-3xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-line bg-paper/60">
                    <button type="button" @click="shiftMonth(-1)" class="px-3.5 py-2 rounded-xl border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink cursor-pointer">
                        ← Prev
                    </button>
                    <div class="text-center">
                        <h3 class="font-display text-xl font-bold text-ink">{{ calendarMonthLabel }}</h3>
                        <button type="button" @click="jumpToNextScheduledMonth" class="font-mono text-[11px] text-vermilion hover:underline cursor-pointer">
                            Jump to next scheduled event
                        </button>
                    </div>
                    <button type="button" @click="shiftMonth(1)" class="px-3.5 py-2 rounded-xl border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink cursor-pointer">
                        Next →
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <div class="min-w-[640px]">
                        <div class="grid grid-cols-7 border-b border-line bg-paper text-center font-mono text-[11px] uppercase tracking-wider text-graphite py-2.5">
                            <div v-for="d in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="d">{{ d }}</div>
                        </div>

                        <div class="grid grid-cols-7 divide-x divide-y divide-line">
                            <div
                                v-for="(cell, idx) in calendarCells"
                                :key="idx"
                                :class="['min-h-[110px] sm:min-h-[120px] p-2 sm:p-2.5 flex flex-col', cell.day ? 'bg-ivory hover:bg-paper/50' : 'bg-paper/40']"
                            >
                                <template v-if="cell.day">
                                    <div class="flex items-center justify-between mb-1.5">
                                        <span class="font-mono text-xs font-bold text-graphite">{{ cell.day }}</span>
                                        <span v-if="cell.events.length" class="w-1.5 h-1.5 rounded-full bg-vermilion"></span>
                                    </div>
                                    <div class="space-y-1.5">
                                        <button
                                            v-for="ev in cell.events"
                                            :key="ev.id"
                                            type="button"
                                            @click="activeDrawerEvent = ev"
                                            class="w-full text-left px-2 py-1 rounded-lg bg-ink hover:bg-vermilion text-paper text-[11px] font-semibold truncate transition block cursor-pointer"
                                        >
                                            {{ ev.title }}
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination Bar -->
            <PaginationBar :meta="pagination" label="events" @change="goToPage" />
        </section>

        <!-- Slide-Over Quick Event Drawer -->
        <Transition name="drawer">
            <div v-if="activeDrawerEvent" @click="activeDrawerEvent = null" class="fixed inset-0 z-50 bg-ink/60 backdrop-blur-sm flex justify-end">
                <div @click.stop class="bg-ivory w-full max-w-xl h-full overflow-y-auto shadow-2xl border-l border-line flex flex-col justify-between">
                    <div>
                        <div class="relative h-64 bg-ink">
                            <img :src="eventCover(activeDrawerEvent, 0)" :alt="activeDrawerEvent.title" class="w-full h-full object-cover opacity-90">
                            <div class="absolute inset-0 bg-gradient-to-t from-ink/95 via-ink/30 to-transparent"></div>
                            <button type="button" @click="activeDrawerEvent = null"
                                class="absolute top-4 right-4 w-10 h-10 rounded-full bg-ivory text-ink font-bold text-lg flex items-center justify-center shadow-lg hover:bg-vermilion hover:text-white transition cursor-pointer">
                                &times;
                            </button>
                            <div class="absolute bottom-5 left-6 right-6 text-white">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-vermilion text-white">
                                    {{ activeDrawerEvent.category || 'Experience' }}
                                </span>
                                <h3 class="font-display text-2xl font-bold mt-2 leading-snug">{{ activeDrawerEvent.title }}</h3>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <div class="grid grid-cols-2 gap-3 bg-paper border border-line rounded-2xl p-4">
                                <div>
                                    <div class="font-mono text-[10px] uppercase text-graphite">Date &amp; Time</div>
                                    <div class="text-xs font-bold text-ink mt-0.5">{{ formatDate(activeDrawerEvent.starts_at) }}</div>
                                    <div class="font-mono text-[11px] text-graphite">{{ formatTime(activeDrawerEvent.starts_at) }}</div>
                                </div>
                                <div>
                                    <div class="font-mono text-[10px] uppercase text-graphite">Venue</div>
                                    <div class="text-xs font-bold text-ink mt-0.5">{{ activeDrawerEvent.venue }}</div>
                                    <div class="font-mono text-[11px] text-graphite">{{ activeDrawerEvent.city || 'Main Stage' }}</div>
                                </div>
                            </div>

                            <div>
                                <h4 class="font-mono text-[11px] uppercase tracking-wider text-graphite mb-2">Experience Overview</h4>
                                <p class="text-sm text-ink/90 leading-relaxed">{{ activeDrawerEvent.description || 'Curated live experience with verified QR pass entry.' }}</p>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <h4 class="font-mono text-[11px] uppercase tracking-wider text-graphite">Available Ticket Tiers</h4>
                                    <RouterLink :to="`/events/${activeDrawerEvent.id}`" class="text-xs font-bold text-vermilion hover:underline">
                                        Promo Codes &amp; Checkout →
                                    </RouterLink>
                                </div>
                                <div class="space-y-2.5">
                                    <div
                                        v-for="tt in (activeDrawerEvent.ticket_types || [])"
                                        :key="tt.id"
                                        class="flex items-center justify-between p-4 rounded-2xl bg-paper border border-line"
                                    >
                                        <div>
                                            <div class="font-display font-bold text-sm text-ink">{{ tt.name }}</div>
                                            <div class="font-mono text-xs text-graphite mt-0.5">
                                                {{ formatMoney(tt.price) }} • {{ Math.max(0, tt.capacity - tt.sold_count) }} seats left
                                            </div>
                                        </div>
                                        <RouterLink
                                            :to="`/events/${activeDrawerEvent.id}`"
                                            class="px-4 py-2 rounded-full font-display font-bold text-xs bg-ink hover:bg-vermilion text-paper transition"
                                        >
                                            {{ (tt.capacity - tt.sold_count) < 1 ? 'Join Waitlist' : 'Select →' }}
                                        </RouterLink>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-5 border-t border-line bg-paper flex items-center justify-between gap-3">
                        <button type="button" @click="downloadIcs(activeDrawerEvent)" class="px-4 py-2.5 rounded-full border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink cursor-pointer">
                            + Add to Calendar (.ics)
                        </button>
                        <RouterLink :to="`/events/${activeDrawerEvent.id}`" class="px-6 py-2.5 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-xs shadow-sm">
                            Open Box Office →
                        </RouterLink>
                    </div>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import PaginationBar from '../components/PaginationBar.vue';
import { api, authStore, eventCover, formatDate, formatMoney, formatTime, notify } from '../services/api';

const categories = ['All', 'Conference', 'Live Music', 'Workshop', 'Tech & AI', 'Arts & Culture'];

const CATEGORY_BADGES = {
    'Conference': 'bg-amber-50 text-amber-900 border-amber-200',
    'Live Music': 'bg-rose-50 text-rose-900 border-rose-200',
    'Workshop': 'bg-emerald-50 text-emerald-900 border-emerald-200',
    'Tech & AI': 'bg-sky-50 text-sky-900 border-sky-200',
    'Arts & Culture': 'bg-purple-50 text-purple-900 border-purple-200',
};

const events = ref([]);
const spotlightEvent = ref(null);
const loading = ref(true);
const viewMode = ref('list');
const searchQuery = ref('');
const selectedCity = ref('All');
const selectedCategory = ref('All');
const activeDrawerEvent = ref(null);

const pagination = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    from: 0,
    to: 0,
});

const calYear = ref(new Date().getFullYear());
const calMonth = ref(new Date().getMonth());

let searchTimer = null;
function debouncedFilter() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => fetchEvents(1), 260);
}

function selectCategory(cat) {
    selectedCategory.value = cat;
    fetchEvents(1);
}

function categoryStyle(cat) {
    return CATEGORY_BADGES[cat] || 'bg-sand/80 text-ink border-line';
}

const groupedByMonth = computed(() => {
    const map = new Map();
    for (const ev of events.value) {
        const label = new Date(ev.starts_at).toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        if (!map.has(label)) map.set(label, []);
        map.get(label).push(ev);
    }
    return Array.from(map.entries()).map(([label, items]) => ({ label, items }));
});

const calendarMonthLabel = computed(() =>
    new Date(calYear.value, calMonth.value, 1).toLocaleDateString('en-US', { month: 'long', year: 'numeric' })
);

const calendarCells = computed(() => {
    const firstDay = new Date(calYear.value, calMonth.value, 1).getDay();
    const daysInMonth = new Date(calYear.value, calMonth.value + 1, 0).getDate();
    const cells = [];

    for (let i = 0; i < firstDay; i++) cells.push({ day: null, events: [] });
    for (let day = 1; day <= daysInMonth; day++) {
        const dayEvents = events.value.filter(ev => {
            const d = new Date(ev.starts_at);
            return d.getFullYear() === calYear.value && d.getMonth() === calMonth.value && d.getDate() === day;
        });
        cells.push({ day, events: dayEvents });
    }
    while (cells.length % 7 !== 0) cells.push({ day: null, events: [] });
    return cells;
});

function shortMonth(iso) {
    return new Date(iso).toLocaleDateString('en-US', { month: 'short' }).toUpperCase();
}
function shortWeekday(iso) {
    return new Date(iso).toLocaleDateString('en-US', { weekday: 'short' }).toUpperCase();
}
function dayNum(iso) {
    return String(new Date(iso).getDate()).padStart(2, '0');
}

function statsFor(ev) {
    const tiers = ev.ticket_types || [];
    if (!tiers.length) return { minPriceLabel: 'Soon', totalLeft: 0, soldPct: 0, soldOut: false };
    const min = Math.min(...tiers.map(t => Number(t.price)));
    const cap = tiers.reduce((s, t) => s + Number(t.capacity), 0);
    const sold = tiers.reduce((s, t) => s + Number(t.sold_count), 0);
    const left = Math.max(0, cap - sold);
    return {
        minPriceLabel: min === 0 ? 'Free / Paid' : 'From ' + formatMoney(min),
        totalLeft: left,
        soldPct: cap > 0 ? Math.min(100, Math.round((sold / cap) * 100)) : 0,
        soldOut: cap > 0 && left === 0,
    };
}

function resetFilters() {
    searchQuery.value = '';
    selectedCity.value = 'All';
    selectedCategory.value = 'All';
    fetchEvents(1);
}

function shiftMonth(delta) {
    let m = calMonth.value + delta;
    let y = calYear.value;
    if (m > 11) { m = 0; y++; }
    if (m < 0) { m = 11; y--; }
    calMonth.value = m;
    calYear.value = y;
}

function jumpToNextScheduledMonth() {
    if (events.value.length) {
        const d = new Date(events.value[0].starts_at);
        calYear.value = d.getFullYear();
        calMonth.value = d.getMonth();
    }
}

function downloadIcs(ev) {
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

async function goToPage(page) {
    if (page < 1 || page > pagination.value.last_page) return;
    await fetchEvents(page);
    document.getElementById('calendar-hub')?.scrollIntoView({ behavior: 'smooth' });
}

async function fetchEvents(page = 1) {
    loading.value = true;
    try {
        const params = new URLSearchParams({
            page: String(page),
            per_page: '4',
        });
        if (selectedCategory.value !== 'All') params.set('category', selectedCategory.value);
        if (selectedCity.value !== 'All') params.set('city', selectedCity.value);
        if (searchQuery.value.trim()) params.set('search', searchQuery.value.trim());

        const res = await api(`/api/events?${params.toString()}`);
        events.value = res.data || [];
        if (!spotlightEvent.value && events.value.length) {
            spotlightEvent.value = events.value[0];
        }
        pagination.value = {
            current_page: res.current_page || 1,
            last_page: res.last_page || 1,
            total: res.total || events.value.length,
            from: res.from || 0,
            to: res.to || 0,
        };
        if (events.value.length) {
            const d = new Date(events.value[0].starts_at);
            calYear.value = d.getFullYear();
            calMonth.value = d.getMonth();
        }
    } catch (err) {
        notify(err.message, 'error');
    } finally {
        loading.value = false;
    }
}

onMounted(() => fetchEvents(1));
</script>
