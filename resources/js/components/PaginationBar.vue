<template>
    <div
        v-if="meta && meta.total > 0"
        class="mt-6 flex flex-wrap items-center justify-between gap-3 bg-ivory border border-line rounded-2xl px-4 py-3 shadow-sm"
    >
        <div class="font-mono text-xs text-graphite">
            Showing <strong class="text-ink">{{ meta.from || 0 }}–{{ meta.to || 0 }}</strong> of
            <strong class="text-ink">{{ meta.total }}</strong> {{ label }}
        </div>

        <div v-if="meta.last_page > 1" class="flex items-center gap-1.5">
            <button
                type="button"
                :disabled="meta.current_page <= 1"
                @click="$emit('change', meta.current_page - 1)"
                class="px-3 py-1.5 rounded-xl border border-line bg-paper hover:bg-sand text-xs font-bold text-ink disabled:opacity-40 cursor-pointer"
            >
                ← Prev
            </button>

            <button
                v-for="p in pages"
                :key="p"
                type="button"
                @click="$emit('change', p)"
                :class="[
                    'w-8 h-8 rounded-xl font-mono text-xs font-bold transition cursor-pointer',
                    p === meta.current_page
                        ? 'bg-ink text-paper'
                        : 'border border-line bg-paper hover:bg-sand text-ink',
                ]"
            >
                {{ p }}
            </button>

            <button
                type="button"
                :disabled="meta.current_page >= meta.last_page"
                @click="$emit('change', meta.current_page + 1)"
                class="px-3 py-1.5 rounded-xl border border-line bg-paper hover:bg-sand text-xs font-bold text-ink disabled:opacity-40 cursor-pointer"
            >
                Next →
            </button>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    meta: { type: Object, required: true },
    label: { type: String, default: 'items' },
});

defineEmits(['change']);

const pages = computed(() => {
    const last = props.meta?.last_page || 1;
    const cur = props.meta?.current_page || 1;
    const start = Math.max(1, cur - 2);
    const end = Math.min(last, cur + 2);
    const list = [];
    for (let i = start; i <= end; i++) list.push(i);
    return list;
});
</script>
