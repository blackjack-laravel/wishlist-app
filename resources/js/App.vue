<template>
    <main>
        <nav>
            <RouterLink to="/">Home</RouterLink>
            <template v-if="user">
                <RouterLink to="/dashboard">My wishlists</RouterLink>
                <button type="button" @click="handleLogout">Logout</button>
            </template>
            <template v-else>
                <RouterLink to="/login">Login</RouterLink>
                <RouterLink to="/register">Register</RouterLink>
            </template>
        </nav>

        <RouterView />
    </main>
</template>

<script setup>
import { ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { getUser, logout } from './auth';

const route = useRoute();
const router = useRouter();
const user = ref(null);

async function refreshUser() {
    user.value = await getUser();
}

watch(() => route.fullPath, refreshUser, { immediate: true });

async function handleLogout() {
    await logout();
    user.value = null;
    await router.push({ name: 'login' });
}
</script>
