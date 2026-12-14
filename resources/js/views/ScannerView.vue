<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Executive Dark Gate Operations Header -->
        <div
            class="bg-editorial-dark text-paper rounded-3xl p-6 sm:p-8 mb-8 border border-white/10 shadow-xl"
        >
            <div
                class="flex flex-col lg:flex-row lg:items-center justify-between gap-6"
            >
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 font-mono text-[10px] uppercase tracking-widest text-emerald-300"
                        >
                            <span
                                class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"
                            ></span>
                            Gate Operations Active
                        </span>
                        <span
                            class="px-3 py-1 rounded-full bg-white/6 border border-white/10 font-mono text-[10px] uppercase text-neutral-300"
                        >
                            Operator: {{ authStore.user?.name || "Gate Staff" }}
                        </span>
                    </div>
                    <h1
                        class="font-display text-3xl sm:text-4xl font-bold text-white tracking-tight"
                    >
                        Venue Gate Verification Terminal
                    </h1>
                    <p class="text-sm text-neutral-300 max-w-2xl">
                        Scan digital QR passes via camera, decode pass
                        screenshots, or verify Pass IDs manually. Duplicate
                        re-entry is blocked atomically across all gates.
                    </p>
                </div>

                <!-- Event Gate Selector + Audio Feedback Toggle -->
                <div
                    class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full lg:w-auto"
                >
                    <select
                        v-model="selectedEventId"
                        @change="loadRecent(1)"
                        class="w-full sm:w-auto px-4 py-2.5 rounded-2xl bg-white/10 border border-white/15 text-xs font-bold text-white focus:outline-none focus:border-vermilion sm:max-w-xs"
                    >
                        <option value="" class="text-ink">
                            All Active Event Gates
                        </option>
                        <option
                            v-for="ev in eventsList"
                            :key="ev.id"
                            :value="String(ev.id)"
                            class="text-ink"
                        >
                            {{ ev.title }}
                        </option>
                    </select>

                    <button
                        type="button"
                        @click="soundEnabled = !soundEnabled"
                        :class="[
                            'px-4 py-2.5 rounded-2xl border font-mono text-xs font-bold transition cursor-pointer shrink-0',
                            soundEnabled
                                ? 'bg-white/12 border-white/20 text-emerald-300'
                                : 'bg-white/5 border-white/10 text-neutral-400',
                        ]"
                    >
                        {{ soundEnabled ? "🔊 Audio ON" : "🔇 Audio OFF" }}
                    </button>
                </div>
            </div>

            <!-- 4 Live Telemetry KPI Cards -->
            <div
                class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mt-7 pt-6 border-t border-white/10"
            >
                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div
                        class="font-mono text-[10px] uppercase tracking-wider text-neutral-400"
                    >
                        Verified Entries
                    </div>
                    <div
                        class="font-display text-2xl sm:text-3xl font-bold text-emerald-400 mt-1"
                    >
                        {{ stats.checked_in }}
                    </div>
                </div>

                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div
                        class="font-mono text-[10px] uppercase tracking-wider text-neutral-400"
                    >
                        Pending Arrival
                    </div>
                    <div
                        class="font-display text-2xl sm:text-3xl font-bold text-white mt-1"
                    >
                        {{ stats.remaining }}
                    </div>
                </div>

                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div class="flex items-center justify-between">
                        <div
                            class="font-mono text-[10px] uppercase tracking-wider text-neutral-400"
                        >
                            Arrival Rate
                        </div>
                        <span
                            class="font-mono text-[10px] text-emerald-300 font-bold"
                            >{{ gateRate }}%</span
                        >
                    </div>
                    <div
                        class="font-display text-2xl sm:text-3xl font-bold text-white mt-1"
                    >
                        {{ stats.checked_in }}
                        <span class="text-sm font-normal text-neutral-400"
                            >/ {{ stats.total_issued }}</span
                        >
                    </div>
                    <div
                        class="h-1.5 rounded-full bg-white/10 overflow-hidden mt-2"
                    >
                        <div
                            class="h-full rounded-full bg-emerald-400 transition-all"
                            :style="{ width: gateRate + '%' }"
                        ></div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white/6 border border-white/10 p-4">
                    <div
                        class="font-mono text-[10px] uppercase tracking-wider text-neutral-400"
                    >
                        Shift Activity
                    </div>
                    <div
                        class="font-display text-2xl sm:text-3xl font-bold text-amber-300 mt-1"
                    >
                        {{ shiftStats.valid + shiftStats.blocked }}
                    </div>
                    <div class="font-mono text-[10px] text-neutral-400 mt-1">
                        {{ shiftStats.valid }} granted •
                        {{ shiftStats.blocked }} blocked
                    </div>
                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-12 gap-8 items-start">
            <!-- Left Column: Optical Viewfinder + Image Decode + Manual Token -->
            <div class="lg:col-span-5 space-y-5">
                <!-- Optical Camera Housing -->
                <div
                    class="bg-[#141412] text-paper rounded-3xl p-6 shadow-xl space-y-4 border border-ink"
                >
                    <div
                        class="flex flex-wrap items-center justify-between gap-2"
                    >
                        <div class="flex items-center gap-2">
                            <span
                                :class="[
                                    'w-2.5 h-2.5 rounded-full',
                                    cameraRunning
                                        ? 'bg-emerald-400 animate-pulse'
                                        : 'bg-neutral-500',
                                ]"
                            ></span>
                            <span
                                class="font-mono text-xs uppercase tracking-wider text-neutral-300 font-semibold"
                            >
                                {{
                                    cameraRunning
                                        ? "Optical Sensor Live"
                                        : "Camera Standby"
                                }}
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                v-if="cameraRunning"
                                type="button"
                                @click="flipCamera"
                                class="px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-mono text-[11px] font-bold transition cursor-pointer"
                                title="Switch Front / Rear Lens"
                            >
                                ⇄ Flip Lens
                            </button>
                            <button
                                type="button"
                                @click="toggleCamera"
                                :class="[
                                    'px-4 py-2 rounded-full font-display font-bold text-xs transition cursor-pointer',
                                    cameraRunning
                                        ? 'bg-rose-500/20 border border-rose-400/40 text-rose-200 hover:bg-rose-500/30'
                                        : 'bg-vermilion hover:bg-vermilion-dark text-white shadow-lg shadow-vermilion/25',
                                ]"
                            >
                                {{
                                    cameraRunning
                                        ? "Stop Camera"
                                        : "Launch Camera"
                                }}
                            </button>
                        </div>
                    </div>

                    <!-- Viewfinder Frame with Reticle Corners & Laser Scanline -->
                    <div
                        class="relative rounded-2xl overflow-hidden bg-black/80 border border-white/15 min-h-[290px] flex items-center justify-center"
                    >
                        <div id="qr-reader" class="w-full"></div>

                        <!-- Corner Reticle Overlay -->
                        <div class="pointer-events-none absolute inset-6">
                            <div
                                class="w-6 h-6 border-t-2 border-l-2 border-vermilion rounded-tl-lg absolute top-0 left-0"
                            ></div>
                            <div
                                class="w-6 h-6 border-t-2 border-r-2 border-vermilion rounded-tr-lg absolute top-0 right-0"
                            ></div>
                            <div
                                class="w-6 h-6 border-b-2 border-l-2 border-vermilion rounded-bl-lg absolute bottom-0 left-0"
                            ></div>
                            <div
                                class="w-6 h-6 border-b-2 border-r-2 border-vermilion rounded-br-lg absolute bottom-0 right-0"
                            ></div>
                            <div
                                v-if="cameraRunning"
                                class="absolute left-2 right-2 h-0.5 bg-gradient-to-r from-transparent via-vermilion to-transparent shadow-[0_0_12px_#F03E1E] animate-scanline"
                            ></div>
                        </div>

                        <div
                            v-if="!cameraRunning"
                            class="text-center p-6 space-y-3 z-10"
                        >
                            <div
                                class="w-13 h-13 rounded-2xl bg-white/8 border border-white/10 mx-auto flex items-center justify-center text-neutral-300"
                            >
                                <svg
                                    class="w-6 h-6"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                            </div>
                            <div
                                class="font-display font-bold text-sm text-white"
                            >
                                Ready for QR Gate Scan
                            </div>
                            <p
                                class="font-mono text-[11px] text-neutral-400 max-w-xs mx-auto"
                            >
                                Start live camera or upload a QR pass image
                                below to verify entry.
                            </p>
                        </div>
                    </div>

                    <!-- Scan from Image File Fallback -->
                    <div class="flex items-center justify-between pt-1">
                        <span class="font-mono text-[11px] text-neutral-400"
                            >Have a QR screenshot?</span
                        >
                        <label
                            class="px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/18 border border-white/15 text-xs font-bold text-paper cursor-pointer transition"
                        >
                            <span>Upload QR Image</span>
                            <input
                                type="file"
                                accept="image/*"
                                @change="handleQrImageUpload"
                                class="hidden"
                            />
                        </label>
                    </div>
                    <div id="qr-file-temp" class="hidden"></div>
                </div>

                <!-- Manual Gate Pass ID Form -->
                <form
                    @submit.prevent="verifyToken(manualToken)"
                    class="card-elevated rounded-3xl p-6 space-y-3"
                >
                    <div class="flex items-center justify-between">
                        <label
                            class="block text-xs font-bold uppercase tracking-wider text-ink"
                            >Manual Pass ID Entry</label
                        >
                        <button
                            v-if="manualToken"
                            type="button"
                            @click="manualToken = ''"
                            class="font-mono text-[11px] text-graphite hover:text-ink cursor-pointer"
                        >
                            Clear
                        </button>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input
                            v-model="manualToken"
                            type="text"
                            required
                            placeholder="xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx"
                            class="input-pro font-mono !text-xs"
                        />
                        <button
                            :disabled="busy"
                            type="submit"
                            class="px-6 py-3 rounded-2xl bg-ink hover:bg-vermilion text-paper font-display font-bold text-xs transition shrink-0 cursor-pointer shadow-2xs"
                        >
                            {{ busy ? "Checking..." : "Check In →" }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Live Inspection Verdict + Searchable Gate Log -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Rich Pass Inspection Verdict Card -->
                <div
                    v-if="lastResult"
                    :class="[
                        'rounded-3xl p-6 border-2 shadow-md transition-all space-y-4',
                        lastResult.status === 'ok'
                            ? 'bg-emerald-50 border-emerald-400 text-emerald-950'
                            : lastResult.status === 'duplicate'
                              ? 'bg-amber-50 border-amber-400 text-amber-950'
                              : 'bg-rose-50 border-rose-400 text-rose-950',
                    ]"
                >
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div
                                :class="[
                                    'w-11 h-11 rounded-2xl flex items-center justify-center font-display font-bold text-lg shrink-0',
                                    lastResult.status === 'ok'
                                        ? 'bg-emerald-600 text-white'
                                        : lastResult.status === 'duplicate'
                                          ? 'bg-amber-500 text-white'
                                          : 'bg-rose-600 text-white',
                                ]"
                            >
                                {{
                                    lastResult.status === "ok"
                                        ? "✓"
                                        : lastResult.status === "duplicate"
                                          ? "!"
                                          : "✕"
                                }}
                            </div>
                            <div>
                                <div
                                    class="font-mono text-[11px] font-bold uppercase tracking-widest"
                                >
                                    {{
                                        lastResult.status === "ok"
                                            ? "ACCESS GRANTED — ENTRY VERIFIED"
                                            : lastResult.status === "duplicate"
                                              ? "DUPLICATE PASS BLOCKED (HTTP 409)"
                                              : "UNRECOGNIZED OR INVALID PASS"
                                    }}
                                </div>
                                <h2
                                    class="font-display text-2xl font-bold leading-tight mt-0.5"
                                >
                                    {{ lastResult.headline }}
                                </h2>
                            </div>
                        </div>

                        <button
                            type="button"
                            @click="lastResult = null"
                            class="text-lg font-bold opacity-60 hover:opacity-100 cursor-pointer"
                        >
                            &times;
                        </button>
                    </div>

                    <div
                        v-if="lastResult.ticket"
                        class="grid sm:grid-cols-3 gap-3 p-4 rounded-2xl bg-white/75 border border-black/10 text-xs"
                    >
                        <div>
                            <span
                                class="font-mono text-[10px] uppercase opacity-70 block"
                                >Attendee</span
                            >
                            <strong class="block text-sm mt-0.5">{{
                                lastResult.ticket.user?.name || "Guest"
                            }}</strong>
                            <span class="font-mono text-[11px] opacity-75">{{
                                lastResult.ticket.user?.email
                            }}</span>
                        </div>
                        <div>
                            <span
                                class="font-mono text-[10px] uppercase opacity-70 block"
                                >Event &amp; Venue</span
                            >
                            <strong class="block mt-0.5 truncate">{{
                                lastResult.ticket.ticket_type?.event?.title
                            }}</strong>
                            <span class="opacity-75">{{
                                lastResult.ticket.ticket_type?.event?.venue
                            }}</span>
                        </div>
                        <div>
                            <span
                                class="font-mono text-[10px] uppercase opacity-70 block"
                                >Pass Tier</span
                            >
                            <strong class="block mt-0.5">{{
                                lastResult.ticket.ticket_type?.name
                            }}</strong>
                            <span class="font-mono text-[10px] opacity-75">{{
                                lastResult.timeNote
                            }}</span>
                        </div>
                    </div>

                    <p
                        v-else-if="lastResult.sub"
                        class="text-xs font-mono opacity-85 break-all"
                    >
                        {{ lastResult.sub }}
                    </p>
                </div>

                <!-- Gate Check-In Log with Search & Pagination -->
                <div class="card-elevated rounded-3xl p-6 space-y-4">
                    <div
                        class="flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                    >
                        <div>
                            <h3 class="font-display text-xl font-bold text-ink">
                                Verified Entry Log ({{ recentMeta.total }})
                            </h3>
                            <p class="text-xs text-graphite">
                                Live database record of guests admitted through
                                the gate
                            </p>
                        </div>
                        <button
                            type="button"
                            @click="loadRecent(recentMeta.current_page)"
                            class="self-start sm:self-auto px-3.5 py-1.5 rounded-full border border-line bg-paper hover:bg-sand font-mono text-xs font-bold text-ink cursor-pointer"
                        >
                            ↻ Refresh
                        </button>
                    </div>

                    <!-- Search Guest / Token -->
                    <div class="relative">
                        <svg
                            class="w-4 h-4 text-graphite absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                            />
                        </svg>
                        <input
                            v-model="logSearch"
                            @input="debouncedLogSearch"
                            type="text"
                            placeholder="Search admitted guests by name, email, or Pass ID..."
                            class="input-pro !pl-10 !py-2.5 !text-xs"
                        />
                    </div>

                    <div
                        v-if="!recent.length"
                        class="py-12 text-center space-y-1"
                    >
                        <div class="font-display font-bold text-base text-ink">
                            No matching entries logged yet
                        </div>
                        <p class="text-xs text-graphite">
                            Admitted passes will appear here automatically as
                            guests check in.
                        </p>
                    </div>

                    <div v-else class="space-y-2.5">
                        <div
                            v-for="item in recent"
                            :key="item.id"
                            class="p-4 rounded-2xl bg-paper border border-line flex items-center justify-between gap-3 hover:border-ink/40 transition"
                        >
                            <div class="flex items-center gap-3 min-w-0">
                                <div
                                    class="w-9 h-9 rounded-full bg-ink text-paper font-display font-bold text-xs flex items-center justify-center shrink-0"
                                >
                                    {{
                                        item.user?.name
                                            ?.charAt(0)
                                            ?.toUpperCase() || "G"
                                    }}
                                </div>
                                <div class="min-w-0">
                                    <div
                                        class="font-display font-bold text-sm text-ink truncate"
                                    >
                                        {{ item.user?.name || "Attendee" }}
                                        <span
                                            class="font-mono text-[11px] font-normal text-graphite ml-1"
                                            >{{ item.user?.email }}</span
                                        >
                                    </div>
                                    <div class="text-xs text-graphite truncate">
                                        {{ item.ticket_type?.event?.title }} •
                                        <span
                                            class="font-semibold text-vermilion"
                                            >{{ item.ticket_type?.name }}</span
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="text-right shrink-0">
                                <span
                                    class="inline-block px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-900 font-mono text-[10px] font-bold"
                                >
                                    ✓ {{ formatTime(item.checked_in_at) }}
                                </span>
                                <div
                                    class="font-mono text-[10px] text-graphite mt-1 hidden sm:block"
                                >
                                    {{ item.token?.slice(0, 8) }}...
                                </div>
                            </div>
                        </div>

                        <PaginationBar
                            :meta="recentMeta"
                            label="entries"
                            @change="loadRecent"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Html5Qrcode } from "html5-qrcode";
import { computed, onBeforeUnmount, onMounted, reactive, ref } from "vue";
import PaginationBar from "../components/PaginationBar.vue";
import { api, authStore, formatTime, notify } from "../services/api";
import { getEcho } from "../services/echo";

const manualToken = ref("");
const busy = ref(false);
const cameraRunning = ref(false);
const facingMode = ref("environment");
const soundEnabled = ref(true);

const selectedEventId = ref("");
const logSearch = ref("");
const eventsList = ref([]);

const lastResult = ref(null);
const recent = ref([]);
const recentMeta = ref({
    current_page: 1,
    last_page: 1,
    total: 0,
    from: 0,
    to: 0,
});
const stats = reactive({ checked_in: 0, total_issued: 0, remaining: 0 });
const shiftStats = reactive({ valid: 0, blocked: 0 });

const gateRate = computed(() => {
    if (!stats.total_issued) return 0;
    return Math.min(
        100,
        Math.round((stats.checked_in / stats.total_issued) * 100),
    );
});

let html5Qr = null;
let cooldown = false;
let searchTimer = null;

function debouncedLogSearch() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => loadRecent(1), 260);
}

function playFeedbackTone(ok = true) {
    if (!soundEnabled.value) return;
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.type = ok ? "sine" : "triangle";
        osc.frequency.setValueAtTime(ok ? 880 : 220, ctx.currentTime);
        if (ok) {
            osc.frequency.exponentialRampToValueAtTime(
                1320,
                ctx.currentTime + 0.12,
            );
        }
        gain.gain.setValueAtTime(0.08, ctx.currentTime);
        gain.gain.exponentialRampToValueAtTime(
            0.001,
            ctx.currentTime + (ok ? 0.2 : 0.3),
        );
        osc.start();
        osc.stop(ctx.currentTime + (ok ? 0.2 : 0.3));
    } catch (_) {}
    if (navigator.vibrate) {
        navigator.vibrate(ok ? 80 : [120, 60, 120]);
    }
}

async function verifyToken(rawToken) {
    const token = String(rawToken || "").trim();
    if (!token || busy.value || cooldown) return;

    busy.value = true;
    cooldown = true;
    try {
        const res = await api("/api/check-in", {
            method: "POST",
            body: JSON.stringify({ token }),
        });
        shiftStats.valid += 1;
        playFeedbackTone(true);
        lastResult.value = {
            status: "ok",
            headline: `${res.ticket?.user?.name || "Guest"} Admitted`,
            ticket: res.ticket,
            timeNote: `Checked in at ${formatTime(res.ticket?.checked_in_at || new Date().toISOString())}`,
        };
        manualToken.value = "";
        notify("Access granted — guest checked in!");
        await loadRecent(1);
    } catch (err) {
        shiftStats.blocked += 1;
        playFeedbackTone(false);
        if (err.status === 409) {
            lastResult.value = {
                status: "duplicate",
                headline: "Pass Already Used!",
                ticket: err.payload?.ticket || null,
                timeNote: err.payload?.checked_in_at
                    ? `Already scanned at ${formatTime(err.payload.checked_in_at)}`
                    : "Previously scanned",
                sub: `Previously scanned — duplicate entry prevented.`,
            };
        } else {
            lastResult.value = {
                status: "invalid",
                headline: err.message || "Unrecognized Pass ID",
                ticket: null,
                sub: `Submitted token: ${token}`,
            };
        }
        notify(err.message, "error");
    } finally {
        busy.value = false;
        setTimeout(() => {
            cooldown = false;
        }, 1400);
    }
}

async function startCameraWithMode() {
    html5Qr = new Html5Qrcode("qr-reader");
    await html5Qr.start(
        { facingMode: facingMode.value },
        { fps: 10, qrbox: { width: 230, height: 230 } },
        (decodedText) => verifyToken(decodedText),
        () => {},
    );
    cameraRunning.value = true;
}

async function toggleCamera() {
    if (cameraRunning.value && html5Qr) {
        await html5Qr.stop().catch(() => {});
        cameraRunning.value = false;
        return;
    }
    try {
        await startCameraWithMode();
    } catch (_) {
        notify(
            "Camera unavailable or permission denied. Upload a QR image or enter Pass ID below.",
            "error",
        );
    }
}

async function flipCamera() {
    if (!cameraRunning.value || !html5Qr) return;
    await html5Qr.stop().catch(() => {});
    cameraRunning.value = false;
    facingMode.value =
        facingMode.value === "environment" ? "user" : "environment";
    try {
        await startCameraWithMode();
    } catch (_) {
        facingMode.value = "environment";
    }
}

async function handleQrImageUpload(e) {
    const file = e.target.files?.[0];
    e.target.value = "";
    if (!file) return;
    try {
        const fileScanner = new Html5Qrcode("qr-file-temp");
        const decoded = await fileScanner.scanFile(file, false);
        await verifyToken(decoded);
    } catch (_) {
        notify("Could not detect a valid QR code in that image.", "error");
    }
}

async function loadRecent(page = 1) {
    try {
        const params = new URLSearchParams({
            page: String(page),
            per_page: "6",
        });
        if (selectedEventId.value)
            params.set("event_id", selectedEventId.value);
        if (logSearch.value.trim())
            params.set("search", logSearch.value.trim());

        const res = await api(`/api/check-in/recent?${params.toString()}`);
        Object.assign(stats, res.stats || {});
        if (Array.isArray(res.events)) {
            eventsList.value = res.events;
        }
        const paged = res.recent || {};
        recent.value = Array.isArray(paged) ? paged : paged.data || [];
        recentMeta.value = {
            current_page: paged.current_page || 1,
            last_page: paged.last_page || 1,
            total: paged.total || recent.value.length,
            from: paged.from || 0,
            to: paged.to || 0,
        };
    } catch (_) {}
}

onMounted(() => {
    loadRecent(1);
    const echo = getEcho();
    if (echo) {
        echo.channel("check-ins").listen(".ticket.checked_in", () => {
            loadRecent(recentMeta.value.current_page);
        });
    }
});

onBeforeUnmount(async () => {
    const echo = getEcho();
    if (echo) echo.leave("check-ins");
    if (cameraRunning.value && html5Qr) {
        await html5Qr.stop().catch(() => {});
    }
});
</script>
