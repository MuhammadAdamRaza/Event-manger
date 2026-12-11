<template>
    <div class="min-h-screen flex flex-col bg-paper text-ink">
        <!-- Refined Toast Notification Stack (lifts above mobile bottom dock) -->
        <div
            class="fixed bottom-20 md:bottom-5 right-4 sm:right-5 z-50 flex flex-col gap-2.5 max-w-sm w-[calc(100%-2rem)] sm:w-full pointer-events-none"
        >
            <div
                v-for="t in authStore.toasts"
                :key="t.id"
                class="pointer-events-auto rounded-2xl p-4 shadow-2xl border border-white/10 bg-ink text-paper flex items-start gap-3 backdrop-blur-md"
            >
                <div
                    :class="[
                        'w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5',
                        t.type === 'error'
                            ? 'bg-vermilion/20 text-vermilion'
                            : 'bg-emerald-500/20 text-emerald-400',
                    ]"
                >
                    <svg
                        v-if="t.type === 'error'"
                        class="w-3.5 h-3.5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"
                        />
                    </svg>
                    <svg
                        v-else
                        class="w-3.5 h-3.5"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        viewBox="0 0 24 24"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 13l4 4L19 7"
                        />
                    </svg>
                </div>
                <div class="text-sm font-medium leading-snug flex-1">
                    {{ t.message }}
                </div>
                <button
                    @click="dismissToast(t.id)"
                    class="text-neutral-400 hover:text-white text-base leading-none cursor-pointer"
                >
                    &times;
                </button>
            </div>
        </div>

        <!-- Split-Screen Auth Layout -->
        <div
            v-if="route.meta.layout === 'auth'"
            class="min-h-screen grid lg:grid-cols-12"
        >
            <aside
                class="hidden lg:flex lg:col-span-5 bg-editorial-dark text-paper p-12 flex-col justify-between relative overflow-hidden"
            >
                <RouterLink to="/" class="inline-flex items-center gap-3 group">
                    <div
                        class="w-10 h-10 rounded-xl bg-vermilion text-white flex items-center justify-center shadow-lg shadow-vermilion/25"
                    >
                        <svg
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"
                            />
                        </svg>
                    </div>
                    <div>
                        <span
                            class="font-display font-bold text-xl tracking-tight block leading-none"
                            >STAGEPASS</span
                        >
                        <span
                            class="font-mono text-[10px] uppercase tracking-widest text-neutral-400 block mt-0.5"
                            >Live Culture &amp; Box Office</span
                        >
                    </div>
                </RouterLink>

                <div class="my-auto py-8">
                    <div
                        class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/8 border border-white/15 font-mono text-[11px] uppercase tracking-wider text-amber-200 mb-6"
                    >
                        <span
                            class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"
                        ></span>
                        Verified Digital Ticketing
                    </div>
                    <h2
                        class="font-display text-4xl font-bold leading-[1.1] mb-5"
                    >
                        Built for flagship conferences, concerts &amp; live
                        stages.
                    </h2>
                    <p
                        class="text-neutral-400 text-sm leading-relaxed max-w-md mb-8"
                    >
                        Concurrency-protected seat reservations, Stripe Checkout
                        verification, instant QR PDF passes, and real-time gate
                        check-in telemetry.
                    </p>

                    <div
                        class="bg-[#181816] border border-white/12 rounded-2xl p-5 max-w-md shadow-2xl"
                    >
                        <div
                            class="flex items-center justify-between pb-3.5 mb-3.5 border-b border-dashed border-white/15"
                        >
                            <div>
                                <div
                                    class="font-mono text-[10px] text-vermilion uppercase tracking-widest font-semibold"
                                >
                                    EXECUTIVE PASS
                                </div>
                                <div
                                    class="font-display font-bold text-base text-white mt-0.5"
                                >
                                    Pakistan AI &amp; Cloud Summit
                                </div>
                            </div>
                            <span
                                class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-300 font-mono text-[10px] font-bold"
                                >STRIPE VERIFIED</span
                            >
                        </div>
                        <div
                            class="flex items-center justify-between font-mono text-xs text-neutral-400"
                        >
                            <span>EXPO CENTER, LAHORE</span>
                            <span class="text-white font-semibold"
                                >HALL 2 • 10:00 AM</span
                            >
                        </div>
                    </div>
                </div>

                <div
                    class="flex items-center justify-between text-xs font-mono text-neutral-500"
                >
                    <span>LAHORE • KARACHI • ISLAMABAD</span>
                    <RouterLink
                        to="/"
                        class="text-neutral-300 hover:text-white underline underline-offset-4"
                        >← Back to Calendar</RouterLink
                    >
                </div>
            </aside>

            <main
                class="lg:col-span-7 flex flex-col justify-between p-6 sm:p-12 lg:p-16 bg-paper"
            >
                <div class="flex items-center justify-between">
                    <RouterLink
                        to="/"
                        class="lg:hidden inline-flex items-center gap-2 font-display font-bold text-xl text-ink"
                    >
                        <span
                            class="w-8 h-8 rounded-lg bg-ink text-paper flex items-center justify-center text-sm"
                            >S</span
                        >
                        STAGEPASS
                    </RouterLink>
                    <RouterLink
                        to="/"
                        class="text-xs font-mono uppercase tracking-wider text-graphite hover:text-ink ml-auto"
                    >
                        ← Explore Schedule
                    </RouterLink>
                </div>
                <div class="w-full max-w-md mx-auto my-auto py-8">
                    <RouterView v-slot="{ Component }">
                        <Transition name="page" mode="out-in">
                            <component :is="Component" />
                        </Transition>
                    </RouterView>
                </div>
                <div class="text-xs text-graphite font-mono">
                    Protected by StagePass Sanctum Auth &amp; Row-Level Seat
                    Locking
                </div>
            </main>
        </div>

        <!-- Primary Storefront & App Layout -->
        <template v-else>
            <!-- Top Announcement Strip -->
            <div class="bg-ink text-paper text-xs border-b border-white/10">
                <div
                    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between"
                >
                    <div
                        class="flex items-center gap-2 font-mono text-[11px] tracking-wide uppercase truncate"
                    >
                        <span
                            class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"
                        ></span>
                        <span class="truncate"
                            >Instant QR Passes • Stripe Protected Checkout •
                            Automatic Waitlist</span
                        >
                    </div>
                    <div
                        class="hidden sm:flex items-center gap-4 text-[11px] text-neutral-400 font-mono shrink-0"
                    >
                        <span>LAHORE</span><span>•</span><span>KARACHI</span
                        ><span>•</span><span>ISLAMABAD</span>
                    </div>
                </div>
            </div>

            <!-- Glass Sticky Header -->
            <header
                class="sticky top-0 z-40 bg-paper/90 backdrop-blur-xl border-b border-line"
            >
                <div
                    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] sm:h-[76px] flex items-center justify-between gap-4"
                >
                    <div class="flex items-center gap-8">
                        <RouterLink
                            to="/"
                            class="flex items-center gap-3 group"
                        >
                            <div
                                class="w-10 h-10 rounded-xl bg-ink text-paper flex items-center justify-center group-hover:bg-vermilion transition-colors shadow-sm"
                            >
                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <span
                                    class="font-display font-bold text-xl tracking-tight text-ink block leading-none"
                                    >STAGEPASS</span
                                >
                                <span
                                    class="font-mono text-[10px] uppercase tracking-widest text-graphite block mt-0.5"
                                    >Live Box Office</span
                                >
                            </div>
                        </RouterLink>

                        <!-- Desktop Navigation Pill Bar -->
                        <nav
                            class="hidden md:flex items-center gap-1 bg-ivory/80 border border-line rounded-full p-1"
                        >
                            <RouterLink
                                to="/"
                                exact-active-class="bg-ink text-paper shadow-sm"
                                class="px-4 py-1.5 rounded-full text-xs font-bold text-graphite hover:text-ink transition"
                            >
                                Discover
                            </RouterLink>
                            <RouterLink
                                v-if="isAttendee"
                                to="/tickets"
                                active-class="bg-ink text-paper shadow-sm"
                                class="px-4 py-1.5 rounded-full text-xs font-bold text-graphite hover:text-ink transition"
                            >
                                My Passes
                            </RouterLink>
                            <RouterLink
                                v-if="isAttendee"
                                to="/host-event"
                                active-class="bg-ink text-paper shadow-sm"
                                class="px-4 py-1.5 rounded-full text-xs font-bold text-graphite hover:text-ink transition"
                            >
                                Host Event
                            </RouterLink>
                            <RouterLink
                                v-if="isOrganizer"
                                to="/organizer"
                                active-class="bg-ink text-paper shadow-sm"
                                class="px-4 py-1.5 rounded-full text-xs font-bold text-graphite hover:text-ink transition"
                            >
                                Organizer Studio
                            </RouterLink>
                            <RouterLink
                                v-if="isStaffOrOrg"
                                to="/scanner"
                                active-class="bg-ink text-paper shadow-sm"
                                class="px-4 py-1.5 rounded-full text-xs font-bold text-graphite hover:text-ink transition"
                            >
                                Gate Terminal
                            </RouterLink>
                        </nav>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <template v-if="!isLoggedIn">
                            <RouterLink
                                to="/login"
                                class="hidden sm:inline-block px-4 py-2 rounded-full text-xs font-bold text-ink hover:bg-sand/80 transition"
                            >
                                Sign In
                            </RouterLink>
                            <RouterLink
                                to="/register"
                                class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-full text-xs font-bold bg-vermilion hover:bg-vermilion-dark text-white shadow-sm transition"
                            >
                                Get Started →
                            </RouterLink>
                        </template>
                        <template v-else>
                            <div
                                class="hidden sm:flex items-center gap-2.5 bg-ivory border border-line rounded-full pl-1.5 pr-4 py-1 shadow-2xs"
                            >
                                <div
                                    class="w-7 h-7 rounded-full bg-gradient-to-br from-ink to-neutral-700 text-paper font-display font-bold text-xs flex items-center justify-center"
                                >
                                    {{
                                        authStore.user?.name
                                            ?.charAt(0)
                                            ?.toUpperCase() || "U"
                                    }}
                                </div>
                                <div class="leading-tight">
                                    <div
                                        class="text-xs font-bold text-ink max-w-[130px] truncate"
                                    >
                                        {{ authStore.user?.name }}
                                    </div>
                                    <div
                                        class="font-mono text-[9px] uppercase tracking-wider text-vermilion font-bold"
                                    >
                                        {{ authStore.user?.role }}
                                    </div>
                                </div>
                            </div>
                            <button
                                @click="handleLogout"
                                class="hidden md:inline-block px-3.5 py-2 rounded-full border border-line bg-ivory hover:bg-sand text-xs font-bold text-ink transition cursor-pointer"
                            >
                                Sign Out
                            </button>
                        </template>

                        <!-- Mobile Drawer Trigger Button -->
                        <button
                            @click="mobileMenu = true"
                            class="md:hidden w-10 h-10 rounded-xl border border-line bg-ivory hover:bg-sand text-ink flex items-center justify-center shadow-2xs cursor-pointer"
                            aria-label="Open Menu"
                        >
                            <svg
                                class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4 7h16M4 12h16M10 17h10"
                                />
                            </svg>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Real-App Slide-Over Mobile Navigation Drawer -->
            <Transition name="drawer">
                <div
                    v-if="mobileMenu"
                    @click="mobileMenu = false"
                    class="fixed inset-0 z-50 md:hidden bg-ink/65 backdrop-blur-sm flex justify-end"
                >
                    <aside
                        @click.stop
                        class="w-[86%] max-w-sm h-full bg-paper border-l border-line shadow-2xl flex flex-col justify-between overflow-y-auto"
                    >
                        <div class="p-5 space-y-6">
                            <!-- Drawer Top Header -->
                            <div
                                class="flex items-center justify-between pb-4 border-b border-line"
                            >
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-9 h-9 rounded-xl bg-ink text-paper flex items-center justify-center"
                                    >
                                        <svg
                                            class="w-4 h-4"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2.2"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"
                                            />
                                        </svg>
                                    </div>
                                    <div>
                                        <span
                                            class="font-display font-bold text-lg text-ink block leading-none"
                                            >STAGEPASS</span
                                        >
                                        <span
                                            class="font-mono text-[9px] uppercase tracking-widest text-graphite"
                                            >Navigation</span
                                        >
                                    </div>
                                </div>
                                <button
                                    type="button"
                                    @click="mobileMenu = false"
                                    class="w-9 h-9 rounded-full bg-ivory border border-line text-ink flex items-center justify-center font-bold text-lg cursor-pointer"
                                    aria-label="Close Menu"
                                >
                                    &times;
                                </button>
                            </div>

                            <!-- User Identity Card or Guest CTA -->
                            <div
                                v-if="isLoggedIn"
                                class="p-4 rounded-2xl bg-editorial-dark text-paper border border-white/10 flex items-center gap-3.5 shadow-md"
                            >
                                <div
                                    class="w-11 h-11 rounded-full bg-vermilion text-white font-display font-bold text-base flex items-center justify-center shrink-0"
                                >
                                    {{
                                        authStore.user?.name
                                            ?.charAt(0)
                                            ?.toUpperCase() || "U"
                                    }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div
                                        class="font-display font-bold text-sm text-white truncate"
                                    >
                                        {{ authStore.user?.name }}
                                    </div>
                                    <div
                                        class="font-mono text-[11px] text-neutral-400 truncate"
                                    >
                                        {{ authStore.user?.email }}
                                    </div>
                                    <span
                                        class="inline-block mt-1 px-2 py-0.5 rounded-full bg-white/12 text-amber-300 font-mono text-[9px] font-bold uppercase tracking-wider"
                                    >
                                        {{ authStore.user?.role }} Account
                                    </span>
                                </div>
                            </div>
                            <div
                                v-else
                                class="p-4 rounded-2xl bg-ivory border border-line space-y-3"
                            >
                                <div
                                    class="text-xs text-graphite leading-relaxed"
                                >
                                    Sign in to book verified QR passes, join
                                    sold-out waitlists, or host live events.
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <RouterLink
                                        to="/login"
                                        class="py-2.5 rounded-xl border border-line bg-paper text-center text-xs font-bold text-ink"
                                    >
                                        Sign In
                                    </RouterLink>
                                    <RouterLink
                                        to="/register"
                                        class="py-2.5 rounded-xl bg-vermilion text-center text-xs font-bold text-white"
                                    >
                                        Sign Up →
                                    </RouterLink>
                                </div>
                            </div>

                            <!-- Icon-Rich Drawer Navigation Links -->
                            <div class="space-y-1.5">
                                <div
                                    class="font-mono text-[10px] uppercase tracking-widest text-graphite font-bold px-2 mb-2"
                                >
                                    Menu
                                </div>

                                <RouterLink
                                    v-for="item in mobileDrawerLinks"
                                    :key="item.to"
                                    :to="item.to"
                                    class="flex items-center justify-between p-3.5 rounded-2xl border transition"
                                    :class="
                                        route.path === item.to
                                            ? 'bg-ink text-paper border-ink shadow-sm'
                                            : 'bg-ivory border-line text-ink hover:bg-sand/60'
                                    "
                                >
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="w-8 h-8 rounded-xl flex items-center justify-center"
                                            :class="
                                                route.path === item.to
                                                    ? 'bg-white/15 text-white'
                                                    : 'bg-paper text-ink'
                                            "
                                            v-html="item.icon"
                                        ></span>
                                        <div>
                                            <div
                                                class="font-display font-bold text-sm leading-tight"
                                            >
                                                {{ item.label }}
                                            </div>
                                            <div
                                                :class="[
                                                    'text-[11px]',
                                                    route.path === item.to
                                                        ? 'text-neutral-300'
                                                        : 'text-graphite',
                                                ]"
                                            >
                                                {{ item.sub }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="font-mono text-xs opacity-60"
                                        >→</span
                                    >
                                </RouterLink>
                            </div>
                        </div>

                        <!-- Drawer Bottom Bar -->
                        <div
                            class="p-5 border-t border-line bg-ivory space-y-3"
                        >
                            <div
                                class="flex items-center gap-2 font-mono text-[10px] text-forest font-bold"
                            >
                                <span
                                    class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"
                                ></span>
                                <span
                                    >All Box Office &amp; Gate Systems
                                    Online</span
                                >
                            </div>
                            <button
                                v-if="isLoggedIn"
                                type="button"
                                @click="handleLogout"
                                class="w-full py-3 rounded-2xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-display font-bold text-xs transition cursor-pointer"
                            >
                                Sign Out of StagePass
                            </button>
                        </div>
                    </aside>
                </div>
            </Transition>

            <main class="flex-1 pb-20 md:pb-0">
                <RouterView v-slot="{ Component }">
                    <Transition name="page" mode="out-in">
                        <component :is="Component" />
                    </Transition>
                </RouterView>
            </main>

            <!-- Native-App Style Mobile Bottom Tab Bar -->
            <nav
                class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-ivory/95 backdrop-blur-xl border-t border-line px-2 py-1.5 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]"
            >
                <div
                    class="grid gap-1"
                    :style="{
                        gridTemplateColumns: `repeat(${mobileBottomTabs.length + 1}, minmax(0, 1fr))`,
                    }"
                >
                    <RouterLink
                        v-for="tab in mobileBottomTabs"
                        :key="tab.to"
                        :to="tab.to"
                        class="flex flex-col items-center justify-center py-1.5 rounded-xl transition"
                        :class="
                            route.path === tab.to
                                ? 'text-vermilion font-bold'
                                : 'text-graphite hover:text-ink font-medium'
                        "
                    >
                        <span
                            class="w-5 h-5 mb-0.5 flex items-center justify-center"
                            v-html="tab.icon"
                        ></span>
                        <span class="text-[10px] tracking-tight">{{
                            tab.short
                        }}</span>
                    </RouterLink>

                    <button
                        type="button"
                        @click="mobileMenu = true"
                        class="flex flex-col items-center justify-center py-1.5 rounded-xl text-graphite hover:text-ink font-medium cursor-pointer"
                    >
                        <svg
                            class="w-5 h-5 mb-0.5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                        </svg>
                        <span class="text-[10px] tracking-tight">Menu</span>
                    </button>
                </div>
            </nav>

            <!-- Multi-Column Editorial Platform Footer -->
            <footer
                class="bg-ink text-paper mt-24 pb-20 md:pb-0 border-t border-white/10"
            >
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
                    <div
                        class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/10"
                    >
                        <div class="md:col-span-5 space-y-4">
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-9 h-9 rounded-xl bg-vermilion text-white font-display font-bold flex items-center justify-center"
                                >
                                    S
                                </div>
                                <span
                                    class="font-display font-bold text-xl tracking-tight"
                                    >STAGEPASS</span
                                >
                            </div>
                            <p
                                class="text-sm text-neutral-400 max-w-sm leading-relaxed"
                            >
                                High-concurrency live event ticketing,
                                interactive calendar discovery, and
                                cryptographic gate verification across
                                Pakistan's premier venues.
                            </p>
                            <div
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 font-mono text-[11px] text-emerald-400"
                            >
                                <span
                                    class="w-2 h-2 rounded-full bg-emerald-400"
                                ></span>
                                All Box Office &amp; Gate Systems Operational
                            </div>
                        </div>

                        <div class="md:col-span-2 space-y-2.5">
                            <div
                                class="font-mono text-[11px] uppercase tracking-widest text-neutral-500 mb-3"
                            >
                                Platform
                            </div>
                            <RouterLink
                                to="/"
                                class="block text-sm text-neutral-300 hover:text-white transition"
                                >Live Schedule</RouterLink
                            >
                            <RouterLink
                                to="/tickets"
                                class="block text-sm text-neutral-300 hover:text-white transition"
                                >Pass Wallet</RouterLink
                            >
                            <RouterLink
                                to="/host-event"
                                class="block text-sm text-neutral-300 hover:text-white transition"
                                >Community Hosting</RouterLink
                            >
                        </div>

                        <div class="md:col-span-2 space-y-2.5">
                            <div
                                class="font-mono text-[11px] uppercase tracking-widest text-neutral-500 mb-3"
                            >
                                Operations
                            </div>
                            <RouterLink
                                to="/organizer"
                                class="block text-sm text-neutral-300 hover:text-white transition"
                                >Organizer Studio</RouterLink
                            >
                            <RouterLink
                                to="/scanner"
                                class="block text-sm text-neutral-300 hover:text-white transition"
                                >QR Gate Scanner</RouterLink
                            >
                            <RouterLink
                                to="/login"
                                class="block text-sm text-neutral-300 hover:text-white transition"
                                >Staff Portal</RouterLink
                            >
                        </div>

                        <div class="md:col-span-3 space-y-3">
                            <div
                                class="font-mono text-[11px] uppercase tracking-widest text-neutral-500"
                            >
                                Ticketing Standards
                            </div>
                            <div
                                class="p-4 rounded-2xl bg-white/5 border border-white/10 text-xs text-neutral-300 space-y-1.5"
                            >
                                <div class="font-semibold text-white">
                                    Verified Entry Guarantee
                                </div>
                                <p class="text-neutral-400 leading-relaxed">
                                    Stripe Hosted Checkout, row-locked seat
                                    inventory, and single-scan UUID gate
                                    validation.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div
                        class="pt-7 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-mono text-neutral-500"
                    >
                        <span
                            >© {{ new Date().getFullYear() }} STAGEPASS LIVE.
                            ALL RIGHTS RESERVED.</span
                        >
                        <span>LAHORE • KARACHI • ISLAMABAD</span>
                    </div>
                </div>
            </footer>
        </template>
    </div>
</template>

<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { api, authStore, clearSession, notify } from "./services/api";

const route = useRoute();
const router = useRouter();
const mobileMenu = ref(false);

watch(
    () => route.fullPath,
    () => {
        mobileMenu.value = false;
    },
);

const isLoggedIn = computed(() => Boolean(authStore.token && authStore.user));
const isAttendee = computed(
    () => isLoggedIn.value && authStore.user?.role === "attendee",
);
const isOrganizer = computed(
    () => isLoggedIn.value && authStore.user?.role === "organizer",
);
const isStaffOrOrg = computed(
    () =>
        isLoggedIn.value &&
        ["staff", "organizer"].includes(authStore.user?.role),
);

const ICONS = {
    calendar:
        '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
    ticket: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>',
    plus: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>',
    studio: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>',
    scan: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7V5a2 2 0 012-2h2m10 0h2a2 2 0 012 2v2m0 10v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2M7 12h10"/></svg>',
    user: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>',
};

const mobileDrawerLinks = computed(() => {
    const items = [
        {
            to: "/",
            label: "Discover Events",
            short: "Discover",
            sub: "Schedule, grid & monthly calendar",
            icon: ICONS.calendar,
        },
    ];
    if (isAttendee.value) {
        items.push({
            to: "/tickets",
            label: "My Digital Passes",
            short: "Passes",
            sub: "QR tickets, PDFs & waitlist",
            icon: ICONS.ticket,
        });
        items.push({
            to: "/host-event",
            label: "Host an Event",
            short: "Host",
            sub: "Submit your event proposal",
            icon: ICONS.plus,
        });
    }
    if (isOrganizer.value) {
        items.push({
            to: "/organizer",
            label: "Organizer Studio",
            short: "Studio",
            sub: "Revenue, tiers, promos & CSV",
            icon: ICONS.studio,
        });
    }
    if (isStaffOrOrg.value) {
        items.push({
            to: "/scanner",
            label: "Gate QR Terminal",
            short: "Scanner",
            sub: "Camera QR verification & log",
            icon: ICONS.scan,
        });
    }
    return items;
});

const mobileBottomTabs = computed(() => {
    if (!isLoggedIn.value) {
        return [
            { to: "/", short: "Discover", icon: ICONS.calendar },
            { to: "/login", short: "Sign In", icon: ICONS.user },
            { to: "/register", short: "Join", icon: ICONS.plus },
        ];
    }
    return mobileDrawerLinks.value.slice(0, 3);
});

function dismissToast(id) {
    const idx = authStore.toasts.findIndex((t) => t.id === id);
    if (idx !== -1) authStore.toasts.splice(idx, 1);
}

async function handleLogout() {
    mobileMenu.value = false;
    try {
        if (authStore.token) await api("/api/auth/logout", { method: "POST" });
    } catch (_) {}
    clearSession();
    notify("Signed out of StagePass.");
    router.push("/");
}
</script>
