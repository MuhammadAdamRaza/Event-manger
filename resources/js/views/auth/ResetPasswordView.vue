<template>
    <div class="card-elevated rounded-3xl p-7 sm:p-9">
        <div class="mb-7">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold mb-2">Security Update</span>
            <h1 class="font-display text-3xl font-bold text-ink">Set a new password</h1>
            <p class="text-sm text-graphite mt-1.5">Choose a strong new password to complete your account recovery.</p>
        </div>

        <div v-if="errorMsg" class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold">
            {{ errorMsg }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Email Address</label>
                <input v-model="email" type="email" required placeholder="name@domain.com" class="input-pro">
            </div>

            <div v-if="!route.params.token">
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Recovery Token</label>
                <input v-model="token" type="text" required placeholder="Paste reset token" class="input-pro font-mono !text-xs">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">New Password</label>
                <input v-model="password" type="password" required minlength="8" placeholder="Minimum 8 characters" class="input-pro">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Confirm New Password</label>
                <input v-model="passwordConfirmation" type="password" required minlength="8" placeholder="Repeat new password" class="input-pro">
            </div>

            <button :disabled="loading" type="submit"
                class="w-full py-3.5 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm tracking-wide transition disabled:opacity-60 mt-2 cursor-pointer shadow-sm">
                {{ loading ? 'Updating password...' : 'Update Password & Sign In →' }}
            </button>
        </form>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api, notify } from '../../services/api';

const route = useRoute();
const router = useRouter();

const email = ref(String(route.query.email || ''));
const token = ref(String(route.params.token || route.query.token || ''));
const password = ref('');
const passwordConfirmation = ref('');
const loading = ref(false);
const errorMsg = ref('');

async function submit() {
    if (password.value !== passwordConfirmation.value) {
        errorMsg.value = 'Passwords do not match.';
        return;
    }
    loading.value = true;
    errorMsg.value = '';
    try {
        const res = await api('/api/auth/reset-password', {
            method: 'POST',
            body: JSON.stringify({
                token: token.value.trim(),
                email: email.value.trim(),
                password: password.value,
                password_confirmation: passwordConfirmation.value,
            }),
        });
        notify(res.message || 'Password updated! Please sign in.');
        router.push('/login');
    } catch (err) {
        errorMsg.value = err.message;
    } finally {
        loading.value = false;
    }
}
</script>
