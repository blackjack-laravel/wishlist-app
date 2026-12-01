<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { register } from '../auth';

const router = useRouter();
const name = ref('');
const email = ref('');
const password = ref('');
const passwordConfirmation = ref('');
const error = ref('');

async function submit() {
    error.value = '';

    try {
        await register({
            name: name.value,
            email: email.value,
            password: password.value,
            password_confirmation: passwordConfirmation.value,
        });

        await router.replace('/dashboard');
    } catch {
        error.value = 'Registration failed.';
    }
}
</script>

<template>
    <h1>Register</h1>
    <form @submit.prevent="submit">
        <input v-model="name" placeholder="Name" required>
        <input v-model="email" type="email" placeholder="Email" required>
        <input v-model="password" type="password" placeholder="Password" required>
        <input
            v-model="passwordConfirmation"
            type="password"
            placeholder="Confirm password"
            required
        >
        <button type="submit">Register</button>
        <p v-if="error">{{ error }}</p>
    </form>
</template>
