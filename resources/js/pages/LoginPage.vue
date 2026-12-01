<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { login } from '../auth';

const route = useRoute();
const router = useRouter();

const email = ref('');
const password = ref('');
const errors = ref({});
const submitting = ref(false);

async function submit() {
    errors.value = {};
    submitting.value = true;

    try {
        await login({
            email: email.value,
            password: password.value,
        });

        await router.replace(route.query.redirect || { name: 'dashboard' });
    } catch (error) {
        errors.value = error.response?.status === 422
            ? (error.response.data.errors || {})
            : { form: ['Unable to login. Please try again.'] };
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <main class="mx-auto max-w-md px-4 py-16 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-3xl font-bold text-slate-950">Welcome back</h1>

            <form class="mt-6 space-y-5" @submit.prevent="submit">
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">
                        Email
                    </label>

                    <input
                        id="email"
                        v-model="email"
                        type="email"
                        autocomplete="email"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >

                    <p
                        v-for="message in errors.email"
                        :key="message"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ message }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">
                        Password
                    </label>

                    <input
                        id="password"
                        v-model="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 font-semibold text-white hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-60"
                >
                    {{ submitting ? 'Logging in...' : 'Login' }}
                </button>

                <p
                    v-for="message in errors.form"
                    :key="message"
                    class="text-sm text-red-600"
                >
                    {{ message }}
                </p>
            </form>
        </div>
    </main>
</template>
