<template>
    <div class="card-elevated rounded-3xl p-7 sm:p-9">
        <div class="mb-6">
            <span class="inline-block font-mono text-[11px] uppercase tracking-widest text-vermilion font-bold mb-2">Get Started</span>
            <h1 class="font-display text-3xl font-bold text-ink">Create your account</h1>
            <p class="text-sm text-graphite mt-1.5">
                Already registered?
                <RouterLink to="/login" class="font-bold text-ink hover:text-vermilion underline underline-offset-4">Sign in</RouterLink>
            </p>
        </div>

        <div v-if="errorMsg" class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold">
            {{ errorMsg }}
        </div>

        <form @submit.prevent="submit" class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-2">Account Type</label>
                <div class="grid grid-cols-3 gap-2">
                    <button
                        v-for="r in roles"
                        :key="r.value"
                        type="button"
                        @click="role = r.value"
                        :class="[
                            'p-3 rounded-2xl text-left transition cursor-pointer',
                            role === r.value
                                ? 'border-2 border-ink bg-ink text-paper shadow-xs'
                                : 'border border-line bg-paper text-ink hover:border-ink/50',
                        ]"
                    >
                        <div class="font-display font-bold text-xs">{{ r.label }}</div>
                        <div class="text-[11px] opacity-80 mt-0.5">{{ r.sub }}</div>
                    </button>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Full Name</label>
                <input v-model="name" type="text" required placeholder="Muhammad Adam Raza" class="input-pro">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Email Address</label>
                <input v-model="email" type="email" required placeholder="name@domain.com" class="input-pro">
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Password</label>
                    <input v-model="password" type="password" required minlength="8" placeholder="Min. 8 chars" class="input-pro">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-ink mb-1.5">Confirm</label>
                    <input v-model="passwordConfirmation" type="password" required minlength="8" placeholder="Repeat password" class="input-pro">
                </div>
            </div>

            <button :disabled="loading" type="submit"
                class="w-full py-3.5 rounded-2xl bg-vermilion hover:bg-vermilion-dark text-white font-display font-bold text-sm tracking-wide transition disabled:opacity-60 mt-2 cursor-pointer shadow-sm">
                {{ loading ? 'Creating account...' : 'Create StagePass Account →' }}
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

const roles = [
    { value: 'attendee', label: 'Attendee', sub: 'Book passes' },
    { value: 'organizer', label: 'Organizer', sub: 'Host events' },
    { value: 'staff', label: 'Gate Staff', sub: 'Scan QR' },
];

const name = ref('');
const email = ref('');
const password = ref('');
const passwordConfirmation = ref('');
const role = ref(['attendee', 'organizer', 'staff'].includes(route.query.role) ? route.query.role : 'attendee');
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
        const data = await api('/api/auth/register', {
            method: 'POST',
            body: JSON.stringify({
                name: name.value.trim(),
                email: email.value.trim(),
                password: password.value,
                password_confirmation: passwordConfirmation.value,
                role: role.value,
            }),
        });
        setSession(data.token, data.user);
        notify('Welcome to StagePass!');
        if (data.user.role === 'organizer') router.push('/organizer');
        else if (data.user.role === 'staff') router.push('/scanner');
        else router.push('/');
    } catch (err) {
        errorMsg.value = err.message;
    } finally {
        loading.value = false;
    }
}
</script>
