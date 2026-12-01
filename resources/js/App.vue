<script setup>
import { useRoute, useRouter } from 'vue-router';
import { currentUser, getUser, logout } from './auth';

const route = useRoute();
const router = useRouter();

getUser();

async function handleLogout() {
    await logout();
    await router.replace({ name: 'login' });
}
</script>

<template>
    <nav>
        <RouterLink :to="{ name: 'home' }">Home</RouterLink>

        <template v-if="currentUser">
            <RouterLink :to="{ name: 'dashboard' }">My wishlists</RouterLink>
            <button type="button" @click="handleLogout">Logout</button>
        </template>

        <template v-else>
            <RouterLink :to="{ name: 'login' }">Login</RouterLink>
            <RouterLink :to="{ name: 'register' }">Register</RouterLink>
        </template>
    </nav>

    <RouterView />
</template>
