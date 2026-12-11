<template>
    <div class="card-elevated rounded-3xl p-7 sm:p-9">
        <div class="mb-7">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold mb-2">Member Access</span>
            <h1 class="font-display text-3xl font-bold text-ink">Sign in to StagePass</h1>
            <p class="text-sm text-graphite mt-1.5">
                Don't have an account?
                <RouterLink to="/register" class="font-bold text-ink hover:text-vermilion underline underline-offset-4">Create one free</RouterLink>
            </p>
        </div>

        <div v-if="errorMsg" class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold">
            {{ errorMsg }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Email Address</label>
                <input v-model="email" type="email" required placeholder="name@domain.com" class="input-pro">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink">Password</label>
                    <RouterLink to="/forgot-password" class="text-xs font-semibold text-vermilion hover:underline">Forgot password?</RouterLink>
                </div>
                <div class="relative">
                    <input v-model="password" :type="showPw ? 'text' : 'password'" required placeholder="Enter your password" class="input-pro !pr-16">
                    <button type="button" @click="showPw = !showPw" class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-mono uppercase text-graphite hover:text-ink cursor-pointer">
                        {{ showPw ? 'Hide' : 'Show' }}
                    </button>
                </div>
            </div>

            <button :disabled="loading" type="submit"
                class="w-full py-3.5 rounded-2xl bg-ink hover:bg-vermilion text-paper font-display font-bold text-sm tracking-wide transition disabled:opacity-60 cursor-pointer shadow-sm mt-2">
                {{ loading ? 'Authenticating...' : 'Sign In →' }}
            </button>
        </form>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { api, notify, setSession } from '../../services/api';

const route = useRoute();
const router = useRouter();

const email = ref('');
const password = ref('');
const showPw = ref(false);
const loading = ref(false);
const errorMsg = ref('');

async function submit() {
    loading.value = true;
    errorMsg.value = '';
    try {
        const data = await api('/api/auth/login', {
            method: 'POST',
            body: JSON.stringify({ email: email.value.trim(), password: password.value }),
        });
        setSession(data.token, data.user);
        notify(`Welcome back, ${data.user.name}!`);
        const redirect = route.query.redirect;
        if (redirect && String(redirect).startsWith('/')) {
            router.push(String(redirect));
        } else if (data.user.role === 'organizer') {
            router.push('/organizer');
        } else if (data.user.role === 'staff') {
            router.push('/scanner');
        } else {
            router.push('/');
        }
    } catch (err) {
        errorMsg.value = err.message;
    } finally {
        loading.value = false;
    }
}
</script>
