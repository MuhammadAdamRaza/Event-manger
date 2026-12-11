<template>
    <div>
        <!-- Editorial Hero + Featured Spotlight -->
        <section class="border-b border-line bg-editorial-dark text-paper">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
                <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                    <div class="lg:col-span-6 space-y-5">
                        <div
                            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 font-mono text-[11px] uppercase tracking-widest text-amber-200"
                        >
                            <span
                                class="w-2 h-2 rounded-full bg-vermilion"
                            ></span>
                            Interactive Event Calendar &amp; Box Office
                        </div>
                        <h1
                            class="font-display text-4xl sm:text-5xl lg:text-[54px] font-bold leading-[1.06] tracking-tight"
                        >
                            Explore the cultural
                            <span class="text-vermilion">calendar</span> in real
                            time.
                        </h1>
                        <p
                            class="text-neutral-300 text-base sm:text-lg leading-relaxed max-w-xl"
                        >
                            Switch seamlessly between Schedule List, Grid Cards,
                            and Monthly Calendar views — filter by city or
                            category, and reserve verified QR passes instantly.
                        </p>
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a
                                href="#calendar-hub"
                                class="px-6 py-3.5 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm transition shadow-lg shadow-vermilion/20"
                            >
                                Browse Calendar ↓
                            </a>
                            <RouterLink
                                :to="
                                    authStore.user?.role === 'organizer'
                                        ? '/organizer'
                                        : '/host-event'
                                "
                                class="px-6 py-3.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/20 text-paper font-display font-bold text-sm transition"
                            >
                                Host an Event
                            </RouterLink>
                        </div>
                    </div>

                    <!-- Featured Event Card -->
                    <div class="lg:col-span-6">
                        <div
                            v-if="featuredEvent"
                            @click="activeDrawerEvent = featuredEvent"
                            class="cursor-pointer group rounded-3xl bg-[#1A1A17] border border-white/15 overflow-hidden shadow-2xl hover:border-vermilion/60 transition"
                        >
                            <div class="relative h-56 overflow-hidden">
                                <img
                                    :src="eventCover(featuredEvent, 0)"
                                    :alt="featuredEvent.title"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                />
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-[#1A1A17] via-transparent to-black/30"
                                ></div>
                                <div
                                    class="absolute top-4 left-4 px-3 py-1 rounded-full bg-vermilion text-white font-mono text-[10px] font-bold uppercase tracking-widest"
                                >
                                    ★ Featured Spotlight
                                </div>
                                <div
                                    class="absolute top-4 right-4 bg-paper text-ink rounded-2xl px-3.5 py-2 text-center shadow-lg"
                                >
                                    <div
                                        class="font-mono text-[10px] font-bold text-vermilion"
                                    >
                                        {{
                                            shortMonth(featuredEvent.starts_at)
                                        }}
                                    </div>
                                    <div
                                        class="font-display text-xl font-bold leading-none"
                                    >
                                        {{ dayNum(featuredEvent.starts_at) }}
                                    </div>
                                </div>
                            </div>
                            <div class="p-6">
                                <div
                                    class="flex items-center gap-2 text-xs font-mono text-neutral-400 mb-2"
                                >
                                    <span>{{
                                        featuredEvent.category || "Conference"
                                    }}</span>
                                    <span>•</span>
                                    <span
                                        >{{ featuredEvent.venue
                                        }}<template v-if="featuredEvent.city"
                                            >,
                                            {{ featuredEvent.city }}</template
                                        ></span
                                    >
                                </div>
                                <h3
                                    class="font-display text-2xl font-bold text-white group-hover:text-vermilion transition mb-4"
                                >
                                    {{ featuredEvent.title }}
                                </h3>
                                <div
                                    class="flex items-center justify-between pt-4 border-t border-white/10"
                                >
                                    <div>
                                        <div
                                            class="font-mono text-[10px] uppercase text-neutral-400"
                                        >
                                            Passes Starting At
                                        </div>
                                        <div
                                            class="font-mono text-base font-bold text-white"
                                        >
                                            {{
                                                statsFor(featuredEvent)
                                                    .minPriceLabel
                                            }}
                                        </div>
                                    </div>
                                    <span
                                        class="px-5 py-2.5 rounded-full bg-paper text-ink group-hover:bg-vermilion group-hover:text-white font-display font-bold text-xs transition"
                                    >
                                        Get Tickets →
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Webflow / Elfsight Style Interactive Event Calendar Widget -->
        <section
            id="calendar-hub"
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
        >
            <!-- Control Bar -->
            <div
                class="bg-ivory border border-line rounded-3xl p-5 sm:p-6 shadow-sm mb-8"
            >
                <div
                    class="flex flex-col lg:flex-row lg:items-center justify-between gap-5 pb-5 border-b border-line"
                >
                    <div>
                        <div
                            class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-semibold"
                        >
                            Live Schedule
                        </div>
                        <h2
                            class="font-display text-2xl sm:text-3xl font-bold text-ink mt-0.5"
                        >
                            Upcoming Events Calendar
                        </h2>
                    </div>

                    <!-- 3-View Switcher -->
                    <div
                        class="inline-flex items-center bg-paper border border-line rounded-2xl p-1 self-start lg:self-auto"
                    >
                        <button
                            v-for="v in views"
                            :key="v.id"
                            type="button"
                            @click="viewMode = v.id"
                            :class="[
                                'px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer',
                                viewMode === v.id
                                    ? 'bg-ink text-paper shadow-sm'
                                    : 'text-graphite hover:text-ink',
                            ]"
                        >
                            {{ v.label }}
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="pt-5 space-y-4">
                    <div class="grid sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-7">
                            <input
                                v-model="searchQuery"
                                type="text"
                                placeholder="Search events, venues, cities, or topics..."
                                class="w-full px-4 py-3 rounded-2xl bg-paper border border-line focus:border-ink focus:bg-ivory focus:outline-none text-sm text-ink"
                            />
                        </div>
                        <div class="sm:col-span-3">
                            <select
                                v-model="selectedCity"
                                class="w-full px-4 py-3 rounded-2xl bg-paper border border-line focus:border-ink focus:outline-none text-sm font-semibold text-ink"
                            >
                                <option value="All">All Locations</option>
                                <option value="Lahore">Lahore</option>
                                <option value="Karachi">Karachi</option>
                                <option value="Islamabad">Islamabad</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <button
                                type="button"
                                @click="resetFilters"
                                class="w-full h-full px-4 py-3 rounded-2xl border border-line bg-paper hover:bg-sand text-xs font-mono uppercase tracking-wider font-semibold text-ink transition cursor-pointer"
                            >
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Category Tag Pills -->
                    <div class="flex items-center gap-2 overflow-x-auto pb-1">
                        <button
                            v-for="cat in categories"
                            :key="cat"
                            type="button"
                            @click="selectedCategory = cat"
                            :class="[
                                'shrink-0 px-4 py-2 rounded-full text-xs font-bold border transition cursor-pointer',
                                selectedCategory === cat
                                    ? 'bg-ink text-paper border-ink'
                                    : 'bg-paper text-graphite border-line hover:border-ink hover:text-ink',
                            ]"
                        >
                            {{ cat === "All" ? "All Categories" : cat }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Results Bar -->
            <div class="flex items-center justify-between mb-5 px-1">
                <div
                    class="font-mono text-xs uppercase tracking-wider text-graphite"
                >
                    {{
                        loading
                            ? "LOADING SCHEDULE..."
                            : `${filteredEvents.length} ${filteredEvents.length === 1 ? "EVENT" : "EVENTS"} SCHEDULED`
                    }}
                </div>
                <div class="font-mono text-xs text-graphite hidden sm:block">
                    Click any event for quick preview &amp; booking
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="!loading && filteredEvents.length === 0"
                class="bg-ivory border border-line rounded-3xl p-12 text-center"
            >
                <h3 class="font-display text-xl font-bold text-ink mb-1">
                    No matching events on the schedule
                </h3>
                <p class="text-sm text-graphite mb-5">
                    Try clearing your filters or searching another city.
                </p>
                <button
                    type="button"
                    @click="resetFilters"
                    class="px-5 py-2.5 rounded-full bg-ink text-paper text-xs font-bold uppercase tracking-wider cursor-pointer"
                >
                    Reset All Filters
                </button>
            </div>

            <!-- VIEW 1: SCHEDULE LIST (Grouped by Month) -->
            <div v-else-if="viewMode === 'list'" class="space-y-10">
                <div v-for="group in groupedByMonth" :key="group.label">
                    <div class="flex items-center gap-4 mb-4">
                        <h3
                            class="font-display text-base sm:text-lg font-bold uppercase tracking-wider text-ink bg-sand/80 px-4 py-1.5 rounded-full border border-line"
                        >
                            {{ group.label }}
                        </h3>
                        <div class="h-px bg-line flex-1"></div>
                        <span class="font-mono text-xs text-graphite"
                            >{{ group.items.length }}
                            {{
                                group.items.length === 1 ? "event" : "events"
                            }}</span
                        >
                    </div>

                    <div class="space-y-3.5">
                        <article
                            v-for="(ev, idx) in group.items"
                            :key="ev.id"
                            @click="activeDrawerEvent = ev"
                            class="cursor-pointer group bg-ivory border border-line hover:border-ink rounded-3xl p-4 sm:p-5 shadow-sm hover:shadow-md transition flex flex-col md:flex-row md:items-center gap-5"
                        >
                            <div
                                class="flex md:flex-col items-center justify-center md:w-20 shrink-0 bg-paper border border-line rounded-2xl px-4 py-3 text-center gap-2 md:gap-0"
                            >
                                <span
                                    class="font-mono text-[11px] font-bold text-vermilion"
                                    >{{ shortWeekday(ev.starts_at) }}</span
                                >
                                <span
                                    class="font-display text-2xl sm:text-3xl font-bold text-ink leading-none my-0.5"
                                    >{{ dayNum(ev.starts_at) }}</span
                                >
                                <span
                                    class="font-mono text-[10px] uppercase text-graphite"
                                    >{{ shortMonth(ev.starts_at) }}</span
                                >
                            </div>

                            <div
                                class="w-full md:w-44 h-40 md:h-28 rounded-2xl overflow-hidden shrink-0 bg-sand"
                            >
                                <img
                                    :src="eventCover(ev, idx)"
                                    :alt="ev.title"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                />
                            </div>

                            <div class="flex-1 min-w-0">
                                <div
                                    class="flex flex-wrap items-center gap-2 mb-2"
                                >
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border bg-sand/70 border-line text-ink"
                                    >
                                        {{ ev.category || "Conference" }}
                                    </span>
                                    <span
                                        class="font-mono text-xs text-graphite"
                                        >{{ formatTime(ev.starts_at) }} –
                                        {{ formatTime(ev.ends_at) }}</span
                                    >
                                    <span
                                        v-if="
                                            statsFor(ev).soldPct >= 75 &&
                                            !statsFor(ev).soldOut
                                        "
                                        class="px-2 py-0.5 rounded-full bg-vermilion-soft text-vermilion font-mono text-[10px] font-bold"
                                    >
                                        SELLING FAST
                                    </span>
                                </div>
                                <h4
                                    class="font-display text-xl font-bold text-ink group-hover:text-vermilion transition truncate"
                                >
                                    {{ ev.title }}
                                </h4>
                                <p class="text-sm text-graphite mt-1 truncate">
                                    {{ ev.venue
                                    }}<template v-if="ev.city"
                                        >, {{ ev.city }}</template
                                    >
                                </p>
                            </div>

                            <div
                                class="flex md:flex-col items-center md:items-end justify-between gap-3 pt-3 md:pt-0 border-t md:border-t-0 border-line shrink-0"
                            >
                                <div class="md:text-right">
                                    <div
                                        class="font-mono text-sm font-bold text-ink"
                                    >
                                        {{ statsFor(ev).minPriceLabel }}
                                    </div>
                                    <div
                                        class="font-mono text-[11px] text-graphite"
                                    >
                                        {{ statsFor(ev).totalLeft }} seats open
                                    </div>
                                </div>
                                <RouterLink
                                    :to="`/events/${ev.id}`"
                                    @click.stop
                                    class="px-5 py-2.5 rounded-full font-display font-bold text-xs bg-ink group-hover:bg-vermilion text-paper transition"
                                >
                                    {{
                                        statsFor(ev).soldOut
                                            ? "Sold Out"
                                            : "Get Tickets →"
                                    }}
                                </RouterLink>
                            </div>
                        </article>
                    </div>
                </div>
            </div>

            <!-- VIEW 2: GRID CARDS -->
            <div
                v-else-if="viewMode === 'grid'"
                class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"
            >
                <article
                    v-for="(ev, idx) in filteredEvents"
                    :key="ev.id"
                    @click="activeDrawerEvent = ev"
                    class="cursor-pointer group bg-ivory border border-line hover:border-ink rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition flex flex-col justify-between"
                >
                    <div>
                        <div class="relative h-52 bg-sand overflow-hidden">
                            <img
                                :src="eventCover(ev, idx)"
                                :alt="ev.title"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                            />
                            <span
                                class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-[11px] font-bold bg-ivory/95 border border-line text-ink"
                            >
                                {{ ev.category || "Conference" }}
                            </span>
                            <div
                                class="absolute top-3.5 right-3.5 bg-ivory/95 border border-line rounded-2xl px-3 py-1.5 text-center shadow"
                            >
                                <div
                                    class="font-mono text-[10px] font-bold text-vermilion leading-none"
                                >
                                    {{ shortMonth(ev.starts_at) }}
                                </div>
                                <div
                                    class="font-display text-lg font-bold text-ink leading-tight"
                                >
                                    {{ dayNum(ev.starts_at) }}
                                </div>
                            </div>
                        </div>

                        <div class="p-5">
                            <div
                                class="font-mono text-[11px] text-graphite mb-1.5"
                            >
                                {{ formatDate(ev.starts_at) }} •
                                {{ formatTime(ev.starts_at) }}
                            </div>
                            <h3
                                class="font-display text-xl font-bold text-ink group-hover:text-vermilion transition line-clamp-2 mb-2"
                            >
                                {{ ev.title }}
                            </h3>
                            <p class="text-xs text-graphite truncate mb-4">
                                {{ ev.venue
                                }}<template v-if="ev.city"
                                    >, {{ ev.city }}</template
                                >
                            </p>

                            <div class="space-y-1.5">
                                <div
                                    class="flex justify-between font-mono text-[10px] text-graphite"
                                >
                                    <span
                                        >{{ statsFor(ev).soldPct }}%
                                        BOOKED</span
                                    >
                                    <span
                                        >{{ statsFor(ev).totalLeft }} LEFT</span
                                    >
                                </div>
                                <div
                                    class="h-1.5 rounded-full bg-sand overflow-hidden"
                                >
                                    <div
                                        :class="[
                                            'h-full rounded-full',
                                            statsFor(ev).soldPct > 80
                                                ? 'bg-vermilion'
                                                : 'bg-ink',
                                        ]"
                                        :style="{
                                            width: statsFor(ev).soldPct + '%',
                                        }"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="px-5 py-4 bg-paper/60 border-t border-line flex items-center justify-between"
                    >
                        <div>
                            <span
                                class="font-mono text-[10px] uppercase text-graphite block"
                                >Starting</span
                            >
                            <span
                                class="font-mono text-sm font-bold text-ink"
                                >{{ statsFor(ev).minPriceLabel }}</span
                            >
                        </div>
                        <RouterLink
                            :to="`/events/${ev.id}`"
                            @click.stop
                            class="px-4 py-2 rounded-full bg-ink group-hover:bg-vermilion text-paper font-display font-bold text-xs transition"
                        >
                            Tickets →
                        </RouterLink>
                    </div>
                </article>
            </div>

            <!-- VIEW 3: INTERACTIVE MONTHLY CALENDAR -->
            <div
                v-else
                class="bg-ivory border border-line rounded-3xl overflow-hidden shadow-sm"
            >
                <div
                    class="flex items-center justify-between px-6 py-5 border-b border-line bg-paper/60"
                >
                    <button
                        type="button"
                        @click="shiftMonth(-1)"
                        class="px-3.5 py-2 rounded-xl border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink cursor-pointer"
                    >
                        ← Prev
                    </button>
                    <div class="text-center">
                        <h3 class="font-display text-xl font-bold text-ink">
                            {{ calendarMonthLabel }}
                        </h3>
                        <button
                            type="button"
                            @click="jumpToNextScheduledMonth"
                            class="font-mono text-[11px] text-vermilion hover:underline cursor-pointer"
                        >
                            Jump to next scheduled event
                        </button>
                    </div>
                    <button
                        type="button"
                        @click="shiftMonth(1)"
                        class="px-3.5 py-2 rounded-xl border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink cursor-pointer"
                    >
                        Next →
                    </button>
                </div>

                <div
                    class="grid grid-cols-7 border-b border-line bg-paper text-center font-mono text-[11px] uppercase tracking-wider text-graphite py-2.5"
                >
                    <div
                        v-for="d in [
                            'Sun',
                            'Mon',
                            'Tue',
                            'Wed',
                            'Thu',
                            'Fri',
                            'Sat',
                        ]"
                        :key="d"
                    >
                        {{ d }}
                    </div>
                </div>

                <div class="grid grid-cols-7 divide-x divide-y divide-line">
                    <div
                        v-for="(cell, idx) in calendarCells"
                        :key="idx"
                        :class="[
                            'min-h-[118px] p-2.5 flex flex-col',
                            cell.day
                                ? 'bg-ivory hover:bg-paper/60'
                                : 'bg-paper/40',
                        ]"
                    >
                        <template v-if="cell.day">
                            <div
                                class="flex items-center justify-between mb-1.5"
                            >
                                <span
                                    class="font-mono text-xs font-bold text-graphite"
                                    >{{ cell.day }}</span
                                >
                                <span
                                    v-if="cell.events.length"
                                    class="w-1.5 h-1.5 rounded-full bg-vermilion"
                                ></span>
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

            <!-- Pagination Bar -->
            <div
                v-if="pagination.total > 0"
                class="mt-10 flex flex-wrap items-center justify-between gap-4 bg-ivory border border-line rounded-2xl px-5 py-3.5 shadow-sm"
            >
                <div class="font-mono text-xs text-graphite">
                    Showing
                    <strong class="text-ink"
                        >{{ pagination.from || 0 }}–{{
                            pagination.to || 0
                        }}</strong
                    >
                    of
                    <strong class="text-ink">{{ pagination.total }}</strong>
                    events
                </div>
                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        :disabled="pagination.current_page <= 1"
                        @click="goToPage(pagination.current_page - 1)"
                        class="px-3.5 py-2 rounded-xl border border-line bg-paper hover:bg-sand text-xs font-bold text-ink disabled:opacity-40 cursor-pointer"
                    >
                        ← Prev
                    </button>
                    <button
                        v-for="p in pagination.last_page"
                        :key="p"
                        type="button"
                        @click="goToPage(p)"
                        :class="[
                            'w-9 h-9 rounded-xl font-mono text-xs font-bold transition cursor-pointer',
                            p === pagination.current_page
                                ? 'bg-ink text-paper'
                                : 'border border-line bg-paper hover:bg-sand text-ink',
                        ]"
                    >
                        {{ p }}
                    </button>
                    <button
                        type="button"
                        :disabled="
                            pagination.current_page >= pagination.last_page
                        "
                        @click="goToPage(pagination.current_page + 1)"
                        class="px-3.5 py-2 rounded-xl border border-line bg-paper hover:bg-sand text-xs font-bold text-ink disabled:opacity-40 cursor-pointer"
                    >
                        Next →
                    </button>
                </div>
            </div>
        </section>

        <!-- Slide-Over Quick Event Drawer -->
        <div
            v-if="activeDrawerEvent"
            @click="activeDrawerEvent = null"
            class="fixed inset-0 z-50 bg-ink/60 backdrop-blur-sm flex justify-end"
        >
            <div
                @click.stop
                class="bg-ivory w-full max-w-xl h-full overflow-y-auto shadow-2xl border-l border-line flex flex-col justify-between"
            >
                <div>
                    <div class="relative h-60 bg-ink">
                        <img
                            :src="eventCover(activeDrawerEvent, 0)"
                            :alt="activeDrawerEvent.title"
                            class="w-full h-full object-cover opacity-90"
                        />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-ink/90 via-ink/20 to-transparent"
                        ></div>
                        <button
                            type="button"
                            @click="activeDrawerEvent = null"
                            class="absolute top-4 right-4 w-10 h-10 rounded-full bg-ivory text-ink font-bold text-lg flex items-center justify-center shadow-lg hover:bg-vermilion hover:text-white transition cursor-pointer"
                        >
                            &times;
                        </button>
                        <div
                            class="absolute bottom-4 left-6 right-6 text-white"
                        >
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-vermilion text-white"
                            >
                                {{ activeDrawerEvent.category || "Experience" }}
                            </span>
                            <h3 class="font-display text-2xl font-bold mt-2">
                                {{ activeDrawerEvent.title }}
                            </h3>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <div
                            class="grid grid-cols-2 gap-3 bg-paper border border-line rounded-2xl p-4"
                        >
                            <div>
                                <div
                                    class="font-mono text-[10px] uppercase text-graphite"
                                >
                                    Date &amp; Time
                                </div>
                                <div class="text-xs font-bold text-ink mt-0.5">
                                    {{
                                        formatDate(activeDrawerEvent.starts_at)
                                    }}
                                </div>
                                <div
                                    class="font-mono text-[11px] text-graphite"
                                >
                                    {{
                                        formatTime(activeDrawerEvent.starts_at)
                                    }}
                                </div>
                            </div>
                            <div>
                                <div
                                    class="font-mono text-[10px] uppercase text-graphite"
                                >
                                    Venue
                                </div>
                                <div class="text-xs font-bold text-ink mt-0.5">
                                    {{ activeDrawerEvent.venue }}
                                </div>
                                <div
                                    class="font-mono text-[11px] text-graphite"
                                >
                                    {{ activeDrawerEvent.city || "Main Stage" }}
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4
                                class="font-mono text-[11px] uppercase tracking-wider text-graphite mb-2"
                            >
                                About Experience
                            </h4>
                            <p class="text-sm text-ink/90 leading-relaxed">
                                {{
                                    activeDrawerEvent.description ||
                                    "Curated live experience with verified QR pass entry."
                                }}
                            </p>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-3">
                                <h4
                                    class="font-mono text-[11px] uppercase tracking-wider text-graphite"
                                >
                                    Quick Pass Reservation
                                </h4>
                                <RouterLink
                                    :to="`/events/${activeDrawerEvent.id}`"
                                    class="text-xs font-bold text-vermilion hover:underline"
                                >
                                    Full Multi-Pass Checkout →
                                </RouterLink>
                            </div>
                            <div class="space-y-2.5">
                                <div
                                    v-for="tt in activeDrawerEvent.ticket_types ||
                                    []"
                                    :key="tt.id"
                                    class="flex items-center justify-between p-4 rounded-2xl bg-paper border border-line"
                                >
                                    <div>
                                        <div
                                            class="font-display font-bold text-sm text-ink"
                                        >
                                            {{ tt.name }}
                                        </div>
                                        <div
                                            class="font-mono text-xs text-graphite mt-0.5"
                                        >
                                            {{ formatMoney(tt.price) }} •
                                            {{
                                                Math.max(
                                                    0,
                                                    tt.capacity - tt.sold_count,
                                                )
                                            }}
                                            seats left
                                        </div>
                                    </div>
                                    <button
                                        type="button"
                                        :disabled="
                                            tt.capacity - tt.sold_count < 1 ||
                                            bookingBusy
                                        "
                                        @click="
                                            quickBook(
                                                tt.id,
                                                activeDrawerEvent.id,
                                            )
                                        "
                                        class="px-4 py-2 rounded-full font-display font-bold text-xs bg-ink hover:bg-vermilion text-paper disabled:bg-sand disabled:text-graphite transition cursor-pointer"
                                    >
                                        {{
                                            tt.capacity - tt.sold_count < 1
                                                ? "Sold Out"
                                                : "Book 1 Pass"
                                        }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="p-5 border-t border-line bg-paper flex items-center justify-between gap-3"
                >
                    <button
                        type="button"
                        @click="downloadIcs(activeDrawerEvent)"
                        class="px-4 py-2.5 rounded-full border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink cursor-pointer"
                    >
                        + Add to Calendar (.ics)
                    </button>
                    <RouterLink
                        :to="`/events/${activeDrawerEvent.id}`"
                        class="px-6 py-2.5 rounded-full bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-xs"
                    >
                        Full Event Box Office →
                    </RouterLink>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import {
    api,
    authStore,
    eventCover,
    formatDate,
    formatMoney,
    formatTime,
    notify,
} from "../services/api";

const router = useRouter();

const views = [
    { id: "list", label: "Schedule List" },
    { id: "grid", label: "Grid Cards" },
    { id: "calendar", label: "Month Calendar" },
];
const categories = [
    "All",
    "Conference",
    "Live Music",
    "Workshop",
    "Tech & AI",
    "Arts & Culture",
];

const events = ref([]);
const loading = ref(true);
const viewMode = ref("list");
const searchQuery = ref("");
const selectedCity = ref("All");
const selectedCategory = ref("All");
const activeDrawerEvent = ref(null);
const bookingBusy = ref(false);
const pagination = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    from: 0,
    to: 0,
});

const calYear = ref(new Date().getFullYear());
const calMonth = ref(new Date().getMonth());

const featuredEvent = computed(() => events.value[0] || null);

const filteredEvents = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    return events.value.filter((ev) => {
        const matchCat =
            selectedCategory.value === "All" ||
            (ev.category || "Conference") === selectedCategory.value;
        const matchCity =
            selectedCity.value === "All" ||
            (ev.city || "").toLowerCase() ===
                selectedCity.value.toLowerCase() ||
            (ev.venue || "")
                .toLowerCase()
                .includes(selectedCity.value.toLowerCase());
        const matchQ =
            !q ||
            (ev.title || "").toLowerCase().includes(q) ||
            (ev.venue || "").toLowerCase().includes(q) ||
            (ev.city || "").toLowerCase().includes(q) ||
            (ev.description || "").toLowerCase().includes(q);
        return matchCat && matchCity && matchQ;
    });
});

const groupedByMonth = computed(() => {
    const map = new Map();
    for (const ev of filteredEvents.value) {
        const label = new Date(ev.starts_at).toLocaleDateString("en-US", {
            month: "long",
            year: "numeric",
        });
        if (!map.has(label)) map.set(label, []);
        map.get(label).push(ev);
    }
    return Array.from(map.entries()).map(([label, items]) => ({
        label,
        items,
    }));
});

const calendarMonthLabel = computed(() =>
    new Date(calYear.value, calMonth.value, 1).toLocaleDateString("en-US", {
        month: "long",
        year: "numeric",
    }),
);

const calendarCells = computed(() => {
    const firstDay = new Date(calYear.value, calMonth.value, 1).getDay();
    const daysInMonth = new Date(
        calYear.value,
        calMonth.value + 1,
        0,
    ).getDate();
    const cells = [];

    for (let i = 0; i < firstDay; i++) cells.push({ day: null, events: [] });
    for (let day = 1; day <= daysInMonth; day++) {
        const dayEvents = filteredEvents.value.filter((ev) => {
            const d = new Date(ev.starts_at);
            return (
                d.getFullYear() === calYear.value &&
                d.getMonth() === calMonth.value &&
                d.getDate() === day
            );
        });
        cells.push({ day, events: dayEvents });
    }
    while (cells.length % 7 !== 0) cells.push({ day: null, events: [] });
    return cells;
});

function shortMonth(iso) {
    return new Date(iso)
        .toLocaleDateString("en-US", { month: "short" })
        .toUpperCase();
}
function shortWeekday(iso) {
    return new Date(iso)
        .toLocaleDateString("en-US", { weekday: "short" })
        .toUpperCase();
}
function dayNum(iso) {
    return String(new Date(iso).getDate()).padStart(2, "0");
}

function statsFor(ev) {
    const tiers = ev.ticket_types || [];
    if (!tiers.length)
        return {
            minPriceLabel: "Soon",
            totalLeft: 0,
            soldPct: 0,
            soldOut: false,
        };
    const min = Math.min(...tiers.map((t) => Number(t.price)));
    const cap = tiers.reduce((s, t) => s + Number(t.capacity), 0);
    const sold = tiers.reduce((s, t) => s + Number(t.sold_count), 0);
    const left = Math.max(0, cap - sold);
    return {
        minPriceLabel: "From " + formatMoney(min),
        totalLeft: left,
        soldPct: cap > 0 ? Math.min(100, Math.round((sold / cap) * 100)) : 0,
        soldOut: cap > 0 && left === 0,
    };
}

function resetFilters() {
    searchQuery.value = "";
    selectedCity.value = "All";
    selectedCategory.value = "All";
}

function shiftMonth(delta) {
    let m = calMonth.value + delta;
    let y = calYear.value;
    if (m > 11) {
        m = 0;
        y++;
    }
    if (m < 0) {
        m = 11;
        y--;
    }
    calMonth.value = m;
    calYear.value = y;
}

function jumpToNextScheduledMonth() {
    if (filteredEvents.value.length) {
        const d = new Date(filteredEvents.value[0].starts_at);
        calYear.value = d.getFullYear();
        calMonth.value = d.getMonth();
    }
}

async function quickBook(ticketTypeId, eventId) {
    if (!authStore.token) {
        router.push({
            name: "login",
            query: { redirect: `/events/${eventId}` },
        });
        return;
    }
    bookingBusy.value = true;
    try {
        const booking = await api("/api/bookings", {
            method: "POST",
            body: JSON.stringify({ ticket_type_id: ticketTypeId, quantity: 1 }),
        });
        notify(
            `Pass booked! Order #SP-${String(booking.id).padStart(4, "0")} confirmed & PDF queued.`,
        );
        activeDrawerEvent.value = null;
        await fetchEvents();
    } catch (err) {
        notify(err.message, "error");
    } finally {
        bookingBusy.value = false;
    }
}

function downloadIcs(ev) {
    const fmt = (iso) =>
        new Date(iso).toISOString().replace(/[-:]/g, "").split(".")[0] + "Z";
    const ics = [
        "BEGIN:VCALENDAR",
        "VERSION:2.0",
        "PRODID:-//StagePass//Event Calendar//EN",
        "BEGIN:VEVENT",
        `UID:event-${ev.id}@stagepass.pk`,
        `DTSTAMP:${fmt(new Date().toISOString())}`,
        `DTSTART:${fmt(ev.starts_at)}`,
        `DTEND:${fmt(ev.ends_at)}`,
        `SUMMARY:${ev.title}`,
        `LOCATION:${ev.venue}${ev.city ? ", " + ev.city : ""}`,
        "END:VEVENT",
        "END:VCALENDAR",
    ].join("\r\n");
    const url = URL.createObjectURL(
        new Blob([ics], { type: "text/calendar;charset=utf-8" }),
    );
    const a = document.createElement("a");
    a.href = url;
    a.download = `stagepass-event-${ev.id}.ics`;
    a.click();
    URL.revokeObjectURL(url);
}

async function goToPage(page) {
    if (page < 1 || page > pagination.value.last_page) return;
    await fetchEvents(page);
    document
        .getElementById("calendar-hub")
        ?.scrollIntoView({ behavior: "smooth" });
}

async function fetchEvents(page = 1) {
    loading.value = true;
    try {
        const res = await api(`/api/events?page=${page}&per_page=4`);
        events.value = res.data || [];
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
        notify(err.message, "error");
    } finally {
        loading.value = false;
    }
}

onMounted(fetchEvents);
</script>
