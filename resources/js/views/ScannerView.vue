<template>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Gate Header & Telemetry Cards -->
        <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <div class="font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold">Gate Control Terminal</div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink mt-1">QR Pass Verification</h1>
                <p class="text-sm text-graphite mt-1">Atomic DB check-in lock blocks duplicate pass re-entry across all entry gates.</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="card-elevated rounded-2xl px-4 py-2.5 text-center">
                    <div class="font-mono text-[9px] uppercase text-graphite">Checked In</div>
                    <div class="font-display text-lg font-bold text-forest">{{ stats.checked_in }} <span class="text-xs font-normal text-graphite">/ {{ stats.total_issued }}</span></div>
                </div>
                <div class="card-elevated rounded-2xl px-4 py-2.5 text-center">
                    <div class="font-mono text-[9px] uppercase text-graphite">Gate Rate</div>
                    <div class="font-display text-lg font-bold text-ink">{{ gateRate }}%</div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <!-- Left: Optical Camera Viewfinder + Manual Token Input -->
            <div class="lg:col-span-6 space-y-5">
                <div class="bg-editorial-dark text-paper rounded-3xl p-6 shadow-xl space-y-4 border border-white/10">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span :class="['w-2 h-2 rounded-full', cameraRunning ? 'bg-emerald-400 animate-pulse' : 'bg-neutral-500']"></span>
                            <span class="font-mono text-xs uppercase tracking-wider text-neutral-300">
                                {{ cameraRunning ? 'Optical Sensor Active' : 'Optical Scanner Standby' }}
                            </span>
                        </div>
                        <button
                            type="button"
                            @click="toggleCamera"
                            :class="[
                                'px-4 py-2 rounded-full font-display font-bold text-xs transition cursor-pointer',
                                cameraRunning ? 'bg-white/15 hover:bg-white/25 text-white' : 'bg-vermilion hover:bg-vermilion-dark text-white shadow-lg shadow-vermilion/25',
                            ]"
                        >
                            {{ cameraRunning ? 'Stop Camera' : 'Launch Camera' }}
                        </button>
                    </div>

                    <div class="relative rounded-2xl overflow-hidden bg-black/60 border border-white/15 min-h-[280px] flex items-center justify-center">
                        <div id="qr-reader" class="w-full"></div>
                        <div v-if="!cameraRunning" class="text-center p-6 space-y-2">
                            <div class="w-12 h-12 rounded-2xl bg-white/8 border border-white/10 mx-auto flex items-center justify-center text-neutral-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="font-mono text-xs text-neutral-400">Tap "Launch Camera" to scan attendee QR passes</div>
                        </div>
                    </div>
                </div>

                <!-- Manual UUID Verification -->
                <form @submit.prevent="verifyToken(manualToken)" class="card-elevated rounded-3xl p-6 space-y-3">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink">Manual Gate Token Lookup</label>
                    <div class="flex gap-2">
                        <input
                            v-model="manualToken"
                            type="text"
                            required
                            placeholder="Paste ticket UUID (xxxxxxxx-xxxx-...)"
                            class="input-pro font-mono !text-xs"
                        >
                        <button
                            :disabled="busy"
                            type="submit"
                            class="px-6 py-3 rounded-2xl bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition shrink-0 cursor-pointer"
                        >
                            {{ busy ? '...' : 'Verify →' }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Instant Verification Result + Paginated Gate Log -->
            <div class="lg:col-span-6 space-y-6">
                <div
                    v-if="lastResult"
                    :class="[
                        'rounded-3xl p-6 border-2 shadow-md transition-all',
                        lastResult.status === 'ok'
                            ? 'bg-emerald-50 border-emerald-400 text-emerald-950'
                            : lastResult.status === 'duplicate'
                              ? 'bg-amber-50 border-amber-400 text-amber-950'
                              : 'bg-rose-50 border-rose-400 text-rose-950',
                    ]"
                >
                    <div class="font-mono text-xs font-bold uppercase tracking-widest mb-1">
                        {{
                            lastResult.status === 'ok'
                                ? '✓ ACCESS GRANTED — VERIFIED PASS'
                                : lastResult.status === 'duplicate'
                                  ? '⚠ DUPLICATE ENTRY BLOCKED (HTTP 409)'
                                  : '✕ INVALID TICKET TOKEN'
                        }}
                    </div>
                    <h2 class="font-display text-2xl font-bold">{{ lastResult.headline }}</h2>
                    <p v-if="lastResult.sub" class="text-xs font-mono mt-1.5 opacity-85 break-all">{{ lastResult.sub }}</p>
                </div>

                <div class="card-elevated rounded-3xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-display text-lg font-bold text-ink">Recent Verified Entries ({{ recentMeta.total }})</h3>
                        <button type="button" @click="loadRecent(recentMeta.current_page)" class="font-mono text-xs text-vermilion font-bold hover:underline cursor-pointer">
                            Refresh
                        </button>
                    </div>

                    <div v-if="!recent.length" class="py-10 text-center text-xs font-mono text-graphite">
                        NO PASSES CHECKED IN YET
                    </div>

                    <div v-else class="space-y-2.5">
                        <div v-for="item in recent" :key="item.id" class="p-3.5 rounded-2xl bg-paper border border-line flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-display font-bold text-sm text-ink truncate">{{ item.user?.name || 'Attendee' }}</div>
                                <div class="text-xs text-graphite truncate">
                                    {{ item.ticket_type?.event?.title }} • <span class="font-semibold text-ink">{{ item.ticket_type?.name }}</span>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-900 font-mono text-[10px] font-bold shrink-0">
                                {{ formatTime(item.checked_in_at) }}
                            </span>
                        </div>
                        <PaginationBar :meta="recentMeta" label="check-ins" @change="loadRecent" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Html5Qrcode } from 'html5-qrcode';
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import PaginationBar from '../components/PaginationBar.vue';
import { api, formatTime, notify } from '../services/api';

const manualToken = ref('');
const busy = ref(false);
const cameraRunning = ref(false);
const lastResult = ref(null);
const recent = ref([]);
const recentMeta = ref({ current_page: 1, last_page: 1, total: 0, from: 0, to: 0 });
const stats = reactive({ checked_in: 0, total_issued: 0 });

const gateRate = computed(() => {
    if (!stats.total_issued) return 0;
    return Math.min(100, Math.round((stats.checked_in / stats.total_issued) * 100));
});

let html5Qr = null;
let cooldown = false;

async function verifyToken(rawToken) {
    const token = String(rawToken || '').trim();
    if (!token || busy.value || cooldown) return;

    busy.value = true;
    cooldown = true;
    try {
        const res = await api('/api/check-in', {
            method: 'POST',
            body: JSON.stringify({ token }),
        });
        lastResult.value = {
            status: 'ok',
            headline: `${res.ticket?.user?.name || 'Guest'} — ${res.ticket?.ticket_type?.name || 'Pass'}`,
            sub: `${res.ticket?.ticket_type?.event?.title || ''} • Token ${token}`,
        };
        manualToken.value = '';
        notify('Attendee checked in!');
        await loadRecent(1);
    } catch (err) {
        if (err.status === 409) {
            lastResult.value = {
                status: 'duplicate',
                headline: 'Pass Already Checked In!',
                sub: `Previously scanned at ${err.payload?.checked_in_at || 'earlier'} — Atomic DB lock prevented re-entry.`,
            };
        } else {
            lastResult.value = {
                status: 'invalid',
                headline: err.message || 'Invalid QR Pass',
                sub: `Token: ${token}`,
            };
        }
        notify(err.message, 'error');
    } finally {
        busy.value = false;
        setTimeout(() => { cooldown = false; }, 1600);
    }
}

async function toggleCamera() {
    if (cameraRunning.value && html5Qr) {
        await html5Qr.stop().catch(() => {});
        cameraRunning.value = false;
        return;
    }
    try {
        html5Qr = new Html5Qrcode('qr-reader');
        await html5Qr.start(
            { facingMode: 'environment' },
            { fps: 10, qrbox: { width: 230, height: 230 } },
            (decodedText) => verifyToken(decodedText),
            () => {}
        );
        cameraRunning.value = true;
    } catch (_) {
        notify('Camera permission denied or unavailable. Use manual UUID input below.', 'error');
    }
}

async function loadRecent(page = 1) {
    try {
        const res = await api(`/api/check-in/recent?page=${page}&per_page=8`);
        Object.assign(stats, res.stats || {});
        const paged = res.recent || {};
        recent.value = Array.isArray(paged) ? paged : (paged.data || []);
        recentMeta.value = {
            current_page: paged.current_page || 1,
            last_page: paged.last_page || 1,
            total: paged.total || recent.value.length,
            from: paged.from || 0,
            to: paged.to || 0,
        };
    } catch (_) {}
}

onMounted(() => loadRecent(1));

onBeforeUnmount(async () => {
    if (cameraRunning.value && html5Qr) {
        await html5Qr.stop().catch(() => {});
    }
});
</script>
