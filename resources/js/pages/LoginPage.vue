<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { login } from '../auth';

const route = useRoute();
const router = useRouter();
const email = ref('');
const password = ref('');
const error = ref('');

async function submit() {
    error.value = '';

    try {
        await login({ email: email.value, password: password.value });
        await router.replace(route.query.redirect || '/dashboard');
    } catch {
        error.value = 'Login failed.';
    }
}
</script>

<template>
    <h1>Login</h1>
    <form @submit.prevent="submit">
        <input v-model="email" type="email" placeholder="Email" required>
        <input v-model="password" type="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <p v-if="error">{{ error }}</p>
    </form>
</template>
