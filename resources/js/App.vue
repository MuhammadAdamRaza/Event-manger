<template>
    <div class="min-h-screen flex flex-col bg-paper text-ink">
        <!-- Toast Stack -->
        <div class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0">
            <div
                v-for="t in authStore.toasts"
                :key="t.id"
                :class="[
                    'pointer-events-auto border-l-4 rounded-2xl px-4 py-3.5 shadow-2xl flex items-start gap-3 bg-ink text-paper',
                    t.type === 'error' ? 'border-vermilion' : 'border-emerald-400',
                ]"
            >
                <span :class="['w-2.5 h-2.5 rounded-full mt-1.5 shrink-0', t.type === 'error' ? 'bg-vermilion' : 'bg-emerald-400']"></span>
                <div class="text-sm font-medium leading-snug flex-1">{{ t.message }}</div>
            </div>
        </div>

        <!-- Split-Screen Auth Layout -->
        <div v-if="route.meta.layout === 'auth'" class="min-h-screen grid lg:grid-cols-12">
            <aside class="hidden lg:flex lg:col-span-5 bg-editorial-dark text-paper p-12 flex-col justify-between">
                <RouterLink to="/" class="inline-flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-vermilion text-white flex items-center justify-center font-display font-bold text-lg">S</div>
                    <div>
                        <span class="font-display font-bold text-xl tracking-tight block leading-none">STAGEPASS</span>
                        <span class="font-mono text-[10px] uppercase tracking-widest text-neutral-400 block mt-0.5">Live Culture</span>
                    </div>
                </RouterLink>

                <div class="my-auto py-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 font-mono text-[11px] uppercase tracking-wider text-amber-200 mb-6">
                        <span class="w-1.5 h-1.5 rounded-full bg-vermilion"></span> Official Digital Passports
                    </div>
                    <h2 class="font-display text-4xl font-bold leading-[1.12] mb-5">Every great night begins at the gate.</h2>
                    <p class="text-neutral-400 text-sm leading-relaxed max-w-md mb-8">
                        Explore flagship conferences, live concerts, and workshops in Schedule, Grid, or Calendar view — with concurrency-safe seat reservations and QR entry passes.
                    </p>
                    <div class="bg-[#1B1B18] border border-white/15 rounded-2xl p-5 max-w-md shadow-2xl">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-dashed border-white/15">
                            <div>
                                <div class="font-mono text-[10px] text-vermilion uppercase tracking-widest">VIP ACCESS PASS</div>
                                <div class="font-display font-bold text-base text-white mt-0.5">Sufi &amp; Soul Under The Stars</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-300 font-mono text-[10px] font-semibold">VERIFIED</span>
                        </div>
                        <div class="flex items-center justify-between font-mono text-xs text-neutral-400">
                            <span>ALHAMRA ARTS, LAHORE</span>
                            <span class="text-white font-semibold">GATE A • 20:00</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs font-mono text-neutral-500">
                    <span>LAHORE • KARACHI • ISLAMABAD</span>
                    <RouterLink to="/" class="text-neutral-300 hover:text-white underline underline-offset-4">← Back to Calendar</RouterLink>
                </div>
            </aside>

            <main class="lg:col-span-7 flex flex-col justify-between p-6 sm:p-12 lg:p-16 bg-paper">
                <div class="flex items-center justify-between">
                    <RouterLink to="/" class="lg:hidden font-display font-bold text-xl text-ink">STAGEPASS</RouterLink>
                    <RouterLink to="/" class="text-xs font-mono uppercase tracking-wider text-graphite hover:text-ink ml-auto">← Event Schedule</RouterLink>
                </div>
                <div class="w-full max-w-md mx-auto my-auto py-8">
                    <RouterView />
                </div>
                <div class="text-xs text-graphite font-mono">StagePass Sanctum Security &amp; Atomic Seat Locking</div>
            </main>
        </div>

        <!-- Primary Storefront & App Layout -->
        <template v-else>
            <div class="bg-ink text-paper text-xs border-b border-white/10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between">
                    <div class="flex items-center gap-2 font-mono text-[11px] tracking-wide uppercase">
                        <span class="inline-block w-2 h-2 rounded-full bg-vermilion animate-pulse"></span>
                        <span>Verified Digital Passes • Instant QR PDF Delivery</span>
                    </div>
                    <div class="hidden sm:flex items-center gap-4 text-[11px] text-neutral-400 font-mono">
                        <span>LAHORE</span><span>•</span><span>KARACHI</span><span>•</span><span>ISLAMABAD</span>
                    </div>
                </div>
            </div>

            <header class="sticky top-0 z-40 bg-paper/90 backdrop-blur-md border-b border-line">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-8">
                        <RouterLink to="/" class="flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-xl bg-ink text-paper flex items-center justify-center group-hover:bg-vermilion transition-colors">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/>
                                </svg>
                            </div>
                            <div>
                                <span class="font-display font-bold text-xl tracking-tight text-ink block leading-none">STAGEPASS</span>
                                <span class="font-mono text-[10px] uppercase tracking-widest text-graphite block mt-0.5">Event Calendar</span>
                            </div>
                        </RouterLink>

                        <nav class="hidden md:flex items-center gap-1.5">
                            <RouterLink to="/" active-class="bg-ink text-paper" class="px-4 py-2 rounded-full text-sm font-semibold hover:bg-sand/70 transition">
                                Calendar
                            </RouterLink>
                            <RouterLink v-if="isLoggedIn" to="/tickets" active-class="bg-ink text-paper" class="px-4 py-2 rounded-full text-sm font-semibold hover:bg-sand/70 transition">
                                My Passes
                            </RouterLink>
                            <RouterLink v-if="isLoggedIn && !isOrganizer" to="/host-event" active-class="bg-ink text-paper" class="px-4 py-2 rounded-full text-sm font-semibold hover:bg-sand/70 transition">
                                Host Event
                            </RouterLink>
                            <RouterLink v-if="isOrganizer" to="/organizer" active-class="bg-ink text-paper" class="px-4 py-2 rounded-full text-sm font-semibold hover:bg-sand/70 transition">
                                Organizer Studio
                            </RouterLink>
                            <RouterLink v-if="isStaffOrOrg" to="/scanner" active-class="bg-ink text-paper" class="px-4 py-2 rounded-full text-sm font-semibold hover:bg-sand/70 transition">
                                Gate Scanner
                            </RouterLink>
                        </nav>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <template v-if="!isLoggedIn">
                            <RouterLink to="/login" class="px-4 py-2.5 rounded-full text-sm font-semibold text-ink hover:bg-sand/80 transition">
                                Sign In
                            </RouterLink>
                            <RouterLink to="/register" class="px-5 py-2.5 rounded-full text-sm font-semibold bg-vermilion hover:bg-vermilion-dark text-white shadow-sm transition">
                                Create Account →
                            </RouterLink>
                        </template>
                        <template v-else>
                            <div class="hidden sm:flex items-center gap-2.5 bg-ivory border border-line rounded-full pl-2 pr-4 py-1.5">
                                <div class="w-7 h-7 rounded-full bg-ink text-paper font-display font-bold text-xs flex items-center justify-center">
                                    {{ authStore.user?.name?.charAt(0)?.toUpperCase() || 'U' }}
                                </div>
                                <div class="leading-tight">
                                    <div class="text-xs font-bold text-ink">{{ authStore.user?.name }}</div>
                                    <div class="font-mono text-[10px] uppercase tracking-wider text-vermilion font-semibold">{{ authStore.user?.role }}</div>
                                </div>
                            </div>
                            <button @click="handleLogout" class="px-4 py-2 rounded-full border border-line bg-ivory hover:bg-sand text-xs font-semibold text-ink transition cursor-pointer">
                                Sign Out
                            </button>
                        </template>
                        <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 rounded-xl border border-line bg-ivory text-ink cursor-pointer" aria-label="Toggle Menu">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation Drawer -->
                <div v-if="mobileMenu" class="md:hidden border-t border-line bg-ivory px-4 py-3 space-y-1.5">
                    <RouterLink @click="mobileMenu = false" to="/" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-ink hover:bg-sand/70">Calendar</RouterLink>
                    <RouterLink v-if="isLoggedIn" @click="mobileMenu = false" to="/tickets" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-ink hover:bg-sand/70">My Passes</RouterLink>
                    <RouterLink v-if="isLoggedIn && !isOrganizer" @click="mobileMenu = false" to="/host-event" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-ink hover:bg-sand/70">Host Event</RouterLink>
                    <RouterLink v-if="isOrganizer" @click="mobileMenu = false" to="/organizer" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-ink hover:bg-sand/70">Organizer Studio</RouterLink>
                    <RouterLink v-if="isStaffOrOrg" @click="mobileMenu = false" to="/scanner" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-ink hover:bg-sand/70">Gate Scanner</RouterLink>
                </div>
            </header>

            <main class="flex-1">
                <RouterView />
            </main>

            <footer class="bg-ink text-paper mt-20 border-t border-white/10">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-vermilion text-white font-display font-bold flex items-center justify-center">S</div>
                        <span class="font-display font-bold text-lg">STAGEPASS</span>
                        <span class="text-xs text-neutral-400 font-mono ml-2">© {{ new Date().getFullYear() }} LIVE CALENDAR &amp; BOX OFFICE</span>
                    </div>
                    <div class="flex items-center gap-6 text-xs font-mono text-neutral-400">
                        <RouterLink to="/" class="hover:text-white">SCHEDULE</RouterLink>
                        <RouterLink to="/tickets" class="hover:text-white">PASS WALLET</RouterLink>
                        <RouterLink to="/organizer" class="hover:text-white">ORGANIZER</RouterLink>
                        <RouterLink to="/scanner" class="hover:text-white">GATE SCANNER</RouterLink>
                    </div>
                </div>
            </footer>
        </template>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api, authStore, clearSession, notify } from './services/api';

const route = useRoute();
const router = useRouter();
const mobileMenu = ref(false);

const isLoggedIn = computed(() => Boolean(authStore.token && authStore.user));
const isOrganizer = computed(() => isLoggedIn.value && authStore.user?.role === 'organizer');
const isStaffOrOrg = computed(() => isLoggedIn.value && ['staff', 'organizer'].includes(authStore.user?.role));

async function handleLogout() {
    try {
        if (authStore.token) await api('/api/auth/logout', { method: 'POST' });
    } catch (_) {}
    clearSession();
    notify('Signed out of StagePass.');
    router.push('/');
}
</script>
