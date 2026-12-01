<script setup>
import { RouterLink, RouterView, useRouter } from 'vue-router';
import { currentUser, getUser, logout } from './auth';

const router = useRouter();

getUser();

async function handleLogout() {
    await logout();
    await router.replace({ name: 'login' });
}
</script>

<template>
    <div class="min-h-screen bg-slate-50 text-slate-900">
        <nav class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4 sm:px-6">
                <RouterLink
                    :to="{ name: 'home' }"
                    class="text-lg font-bold tracking-tight text-slate-950"
                >
                    Wishlists
                </RouterLink>

                <div class="flex items-center gap-4">
                    <template v-if="currentUser">
                        <RouterLink
                            :to="{ name: 'dashboard' }"
                            class="text-sm font-medium text-slate-600 hover:text-slate-950"
                        >
                            My wishlists
                        </RouterLink>

                        <button
                            type="button"
                            class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                            @click="handleLogout"
                        >
                            Logout
                        </button>
                    </template>

                    <template v-else>
                        <RouterLink
                            :to="{ name: 'login' }"
                            class="text-sm font-medium text-slate-600 hover:text-slate-950"
                        >
                            Login
                        </RouterLink>

                        <RouterLink
                            :to="{ name: 'register' }"
                            class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                        >
                            Register
                        </RouterLink>
                    </template>
                </div>
            </div>
        </nav>

        <RouterView />
    </div>
</template>
