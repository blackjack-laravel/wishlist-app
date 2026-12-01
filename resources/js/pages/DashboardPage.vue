<script setup>
import axios from 'axios';
import { onMounted, ref } from 'vue';

const wishlists = ref([]);
const name = ref('');
const isPublic = ref(false);
const errors = ref({});
const loading = ref(true);

async function load() {
    loading.value = true;

    try {
        const response = await axios.get('/api/wishlists');
        wishlists.value = response.data.wishlists;
    } finally {
        loading.value = false;
    }
}

async function createWishlist() {
    errors.value = {};

    try {
        const response = await axios.post('/api/wishlists', {
            name: name.value,
            is_public: isPublic.value,
        });

        wishlists.value.unshift({
            ...response.data.wishlist,
            items_count: 0,
        });

        name.value = '';
        isPublic.value = false;
    } catch (error) {
        errors.value = error.response?.status === 422
            ? (error.response.data.errors || {})
            : { form: ['Unable to create the wishlist.'] };
    }
}

async function deleteWishlist(wishlist) {
    if (!window.confirm(`Delete "${wishlist.name}" permanently?`)) {
        return;
    }

    await axios.delete(`/api/wishlists/${wishlist.id}`);
    wishlists.value = wishlists.value.filter(({ id }) => id !== wishlist.id);
}

onMounted(load);
</script>

<template>
    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-emerald-600">My wishlists</p>
                <h1 class="mt-1 text-3xl font-bold text-slate-950">My lists</h1>
            </div>
        </div>

        <form
            class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            @submit.prevent="createWishlist"
        >
            <h2 class="text-lg font-semibold text-slate-950">Create a wishlist</h2>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label class="mb-2 block text-sm font-medium text-slate-700" for="name">
                        Name
                    </label>

                    <input
                        id="name"
                        v-model="name"
                        required
                        placeholder="Birthday wishlist"
                        class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                    >

                    <p
                        v-for="message in errors.name"
                        :key="message"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ message }}
                    </p>
                </div>

                <label class="flex items-center gap-2 pb-3 text-sm font-medium text-slate-700">
                    <input v-model="isPublic" type="checkbox" class="size-4 accent-emerald-600">
                    Share publicly
                </label>

                <button
                    type="submit"
                    class="rounded-lg bg-emerald-600 px-5 py-2.5 font-semibold text-white hover:bg-emerald-500"
                >
                    Create
                </button>
            </div>

            <p
                v-for="message in errors.form"
                :key="message"
                class="mt-3 text-sm text-red-600"
            >
                {{ message }}
            </p>
        </form>

        <p v-if="loading" class="mt-8 text-slate-500">Loading wishlists...</p>

        <div
            v-else-if="wishlists.length"
            class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
        >
            <article
                v-for="wishlist in wishlists"
                :key="wishlist.id"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-slate-950">
                            {{ wishlist.name }}
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ wishlist.items_count || 0 }}
                            {{ wishlist.items_count === 1 ? 'item' : 'items' }}
                        </p>
                    </div>

                    <span
                        :class="wishlist.is_public
                            ? 'bg-emerald-50 text-emerald-700'
                            : 'bg-slate-100 text-slate-600'"
                        class="rounded-full px-2.5 py-1 text-xs font-semibold"
                    >
                        {{ wishlist.is_public ? 'Public' : 'Private' }}
                    </span>
                </div>

                <div class="mt-5 flex gap-3">
                    <RouterLink
                        :to="{ name: 'wishlist', params: { id: wishlist.id } }"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                    >
                        Open
                    </RouterLink>

                    <button
                        type="button"
                        class="rounded-lg px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50"
                        @click="deleteWishlist(wishlist)"
                    >
                        Delete
                    </button>
                </div>
            </article>
        </div>

        <div
            v-else
            class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center"
        >
            <h2 class="text-lg font-semibold text-slate-950">No wishlists yet</h2>
            <p class="mt-2 text-sm text-slate-500">
                Create your first wishlist using the form above.
            </p>
        </div>
    </main>
</template>
