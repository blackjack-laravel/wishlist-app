<script setup>
    import { RouterLink } from 'vue-router';
    import { currentUser } from '../auth';
</script>

<template>
    <main class="mx-auto max-w-5xl px-4 py-16 sm:px-6 sm:py-24">
        <section class="max-w-3xl">
            <p class="mb-4 text-sm font-semibold uppercase tracking-widest text-emerald-600">
                Your next gift, organized
            </p>

            <h1 class="text-4xl font-bold tracking-tight text-slate-950 sm:text-6xl">
                Create wishlists worth sharing.
            </h1>

            <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                Keep track of the things you want, add prices and links, and share a public
                wishlist with anyone you choose.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <RouterLink
                    :to="{ name: 'register' }"
                    class="rounded-lg bg-emerald-600 px-5 py-3 font-semibold text-white hover:bg-emerald-500"
                >
                    Create a wishlist
                </RouterLink>


                <RouterLink
                    v-if="!currentUser"
                    :to="{ name: 'login' }"
                    class="rounded-lg border border-slate-300 bg-white px-5 py-3 font-semibold text-slate-700 hover:border-slate-400"
                >
                    Login
                </RouterLink>
            </div>
        </section>
    </main>
</template>
