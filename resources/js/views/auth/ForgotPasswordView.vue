<template>
    <div class="card-elevated rounded-3xl p-7 sm:p-9">
        <div class="mb-7">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold mb-2">Account Recovery</span>
            <h1 class="font-display text-3xl font-bold text-ink">Forgot your password?</h1>
            <p class="text-sm text-graphite mt-1.5">Enter your account email and we will send a secure recovery link to your inbox.</p>
        </div>

        <div v-if="errorMsg" class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold">
            {{ errorMsg }}
        </div>
        <div v-if="successMsg" class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold">
            {{ successMsg }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Registered Email Address</label>
                <input v-model="email" type="email" required placeholder="name@domain.com" class="input-pro">
            </div>

            <button :disabled="loading" type="submit"
                class="w-full py-3.5 rounded-2xl bg-ink hover:bg-vermilion text-paper font-display font-bold text-sm tracking-wide transition disabled:opacity-60 cursor-pointer shadow-sm">
                {{ loading ? 'Sending recovery link...' : 'Send Recovery Link →' }}
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-line text-center">
            <RouterLink to="/login" class="text-xs font-bold text-ink hover:text-vermilion underline underline-offset-4">← Back to Sign In</RouterLink>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { api } from '../../services/api';

const email = ref('');
const loading = ref(false);
const errorMsg = ref('');
const successMsg = ref('');

async function submit() {
    loading.value = true;
    errorMsg.value = '';
    successMsg.value = '';
    try {
        const res = await api('/api/auth/forgot-password', {
            method: 'POST',
            body: JSON.stringify({ email: email.value.trim() }),
        });
        successMsg.value = res.message || 'Recovery link sent! Please check your email inbox.';
    } catch (err) {
        errorMsg.value = err.message;
    } finally {
        loading.value = false;
    }
}
</script>
