<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { register } from '../auth';

const router = useRouter();

const name = ref('');
const email = ref('');
const password = ref('');
const passwordConfirmation = ref('');
const errors = ref({});
const submitting = ref(false);

async function submit() {
    errors.value = {};
    submitting.value = true;

    try {
        await register({
            name: name.value,
            email: email.value,
            password: password.value,
            password_confirmation: passwordConfirmation.value,
        });

        await router.replace({ name: 'dashboard' });
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};
        } else {
            errors.value = {
                form: ['Unable to register. Please try again.'],
            };
        }
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <h1>Register</h1>

    <form @submit.prevent="submit">
        <div>
            <input v-model="name" placeholder="Name" required>
            <p v-for="message in errors.name" :key="message">{{ message }}</p>
        </div>

        <div>
            <input v-model="email" type="email" placeholder="Email" required>
            <p v-for="message in errors.email" :key="message">{{ message }}</p>
        </div>

        <div>
            <input v-model="password" type="password" placeholder="Password" required>
            <p v-for="message in errors.password" :key="message">{{ message }}</p>
        </div>

        <div>
            <input
                v-model="passwordConfirmation"
                type="password"
                placeholder="Confirm password"
                required
            >
        </div>

        <button type="submit" :disabled="submitting">
            {{ submitting ? 'Registering...' : 'Register' }}
        </button>

        <p v-for="message in errors.form" :key="message">{{ message }}</p>
    </form>
</template>
