<script setup>
import { ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { login } from '../auth';

const route = useRoute();
const router = useRouter();
const email = ref('');
const password = ref('');
const errors = ref({});

async function submit() {
    errors.value = {};

    try {
        await login({
            email: email.value,
            password: password.value,
        });

        await router.replace(route.query.redirect || { name: 'dashboard' });
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};
        } else {
            errors.value = { form: ['Unable to login.'] };
        }
    }
}
</script>

<template>
    <h1>Login</h1>

    <form @submit.prevent="submit">
        <input v-model="email" type="email" placeholder="Email" required>
        <p v-for="message in errors.email" :key="message">{{ message }}</p>

        <input v-model="password" type="password" placeholder="Password" required>

        <button type="submit">Login</button>
        <p v-for="message in errors.form" :key="message">{{ message }}</p>
    </form>
</template>
