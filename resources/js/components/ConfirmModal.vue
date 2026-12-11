<template>
    <div
        v-if="open"
        @click="$emit('cancel')"
        class="fixed inset-0 z-50 bg-ink/60 backdrop-blur-sm flex items-center justify-center p-4"
    >
        <div
            @click.stop
            class="bg-ivory border border-line rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4"
        >
            <div class="flex items-start gap-3.5">
                <div
                    :class="[
                        'w-10 h-10 rounded-2xl flex items-center justify-center shrink-0',
                        danger ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-800',
                    ]"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-display text-lg font-bold text-ink">{{ title }}</h3>
                    <p class="text-xs text-graphite mt-1 leading-relaxed">{{ message }}</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-line">
                <button
                    type="button"
                    @click="$emit('cancel')"
                    class="px-4 py-2 rounded-full border border-line bg-paper hover:bg-sand text-xs font-bold text-ink transition cursor-pointer"
                >
                    Keep It
                </button>
                <button
                    type="button"
                    @click="$emit('confirm')"
                    :class="[
                        'px-5 py-2 rounded-full font-display font-bold text-xs text-white transition cursor-pointer',
                        danger ? 'bg-rose-600 hover:bg-rose-700' : 'bg-ink hover:bg-vermilion',
                    ]"
                >
                    {{ confirmLabel }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    open: { type: Boolean, default: false },
    title: { type: String, default: 'Confirm Action' },
    message: { type: String, default: 'Are you sure you want to proceed?' },
    confirmLabel: { type: String, default: 'Confirm' },
    danger: { type: Boolean, default: true },
});

defineEmits(['confirm', 'cancel']);
</script>
