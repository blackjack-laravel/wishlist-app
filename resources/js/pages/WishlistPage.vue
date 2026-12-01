<script setup>
import axios from 'axios';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const wishlist = ref(null);
const name = ref('');
const isPublic = ref(false);
const itemName = ref('');
const itemPrice = ref('');
const itemLink = ref('');
const errors = ref({});
const loading = ref(true);
const saving = ref(false);

const total = computed(() => wishlist.value?.items?.reduce(
    (sum, item) => sum + Number(item.price),
    0,
) || 0);

async function load() {
    loading.value = true;

    try {
        const response = await axios.get(`/api/wishlists/${route.params.id}`);
        wishlist.value = response.data.wishlist;
        name.value = wishlist.value.name;
        isPublic.value = wishlist.value.is_public;
    } finally {
        loading.value = false;
    }
}

async function saveWishlist() {
    saving.value = true;
    errors.value = {};

    try {
        const response = await axios.patch(
            `/api/wishlists/${route.params.id}`,
            {
                name: name.value,
                is_public: isPublic.value,
            },
        );

        wishlist.value = response.data.wishlist;
        isPublic.value = wishlist.value.is_public;
    } catch (error) {
        errors.value = error.response?.status === 422
            ? (error.response.data.errors || {})
            : { form: ['Unable to save the wishlist.'] };
    } finally {
        saving.value = false;
    }
}

async function addItem() {
    errors.value = {};

    try {
        const response = await axios.post(
            `/api/wishlists/${route.params.id}/items`,
            {
                name: itemName.value,
                price: itemPrice.value,
                link: itemLink.value || null,
            },
        );

        wishlist.value.items.push(response.data.item);
        itemName.value = '';
        itemPrice.value = '';
        itemLink.value = '';
    } catch (error) {
        errors.value = error.response?.status === 422
            ? (error.response.data.errors || {})
            : { form: ['Unable to add the item.'] };
    }
}

async function removeItem(item) {
    await axios.delete(
        `/api/wishlists/${route.params.id}/items/${item.id}`,
    );

    wishlist.value.items = wishlist.value.items.filter(({ id }) => id !== item.id);
}

const publicUrl = computed(() => wishlist.value?.share_token
    ? `${window.location.origin}/shared/${wishlist.value.share_token}`
    : '',
);

onMounted(load);
</script>

<template>
    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        <p v-if="loading" class="text-slate-500">Loading wishlist...</p>

        <template v-else-if="wishlist">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div>
                    <p class="text-sm font-semibold text-emerald-600">Private wishlist</p>
                    <h1 class="mt-1 text-3xl font-bold text-slate-950">{{ wishlist.name }}</h1>
                </div>

                <RouterLink
                    :to="{ name: 'dashboard' }"
                    class="text-sm font-semibold text-slate-600 hover:text-slate-950"
                >
                    Back to my wishlists
                </RouterLink>
            </div>

            <section class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(280px,1fr)]">
                <div class="space-y-4">
                    <article
                        v-for="item in wishlist.items"
                        :key="item.id"
                        class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                    >
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h2 class="font-bold text-slate-950">{{ item.name }}</h2>

                                <a
                                    v-if="item.link"
                                    :href="item.link"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="mt-1 block truncate text-sm text-emerald-600 hover:underline"
                                >
                                    {{ item.link }}
                                </a>
                            </div>

                            <div class="flex shrink-0 items-center gap-3">
                                <span class="font-semibold text-slate-950">
                                    £{{ Number(item.price).toFixed(2) }}
                                </span>

                                <button
                                    type="button"
                                    class="rounded-lg px-2 py-1 text-sm font-semibold text-red-600 hover:bg-red-50"
                                    @click="removeItem(item)"
                                >
                                    Remove
                                </button>
                            </div>
                        </div>
                    </article>

                    <div
                        v-if="!wishlist.items.length"
                        class="rounded-2xl border border-dashed border-slate-300 bg-white py-12 text-center"
                    >
                        <p class="text-slate-500">No items have been added yet.</p>
                    </div>
                </div>

                <aside class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h2 class="text-lg font-bold text-slate-950">Add item</h2>

                        <form class="mt-4 space-y-4" @submit.prevent="addItem">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700" for="item-name">
                                    Name
                                </label>
                                <input
                                    id="item-name"
                                    v-model="itemName"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                                >
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700" for="item-price">
                                    Price
                                </label>
                                <input
                                    id="item-price"
                                    v-model="itemPrice"
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                                >
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700" for="item-link">
                                    Link (optional)
                                </label>
                                <input
                                    id="item-link"
                                    v-model="itemLink"
                                    type="url"
                                    placeholder="https://..."
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                                >
                            </div>

                            <p
                                v-for="message in errors.name"
                                :key="`name-${message}`"
                                class="text-sm text-red-600"
                            >
                                {{ message }}
                            </p>

                            <p
                                v-for="message in errors.price"
                                :key="`price-${message}`"
                                class="text-sm text-red-600"
                            >
                                {{ message }}
                            </p>

                            <p
                                v-for="message in errors.link"
                                :key="`link-${message}`"
                                class="text-sm text-red-600"
                            >
                                {{ message }}
                            </p>

                            <button
                                type="submit"
                                class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 font-semibold text-white hover:bg-emerald-500"
                            >
                                Add item
                            </button>
                        </form>
                    </div>

                    <div class="rounded-2xl bg-slate-950 p-5 text-white">
                        <p class="text-sm text-slate-300">Total</p>
                        <p class="mt-1 text-3xl font-bold">£{{ total.toFixed(2) }}</p>
                    </div>

                    <form
                        class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                        @submit.prevent="saveWishlist"
                    >
                        <h2 class="text-lg font-bold text-slate-950">Wishlist settings</h2>

                        <label class="mt-4 block">
                            <span class="mb-2 block text-sm font-medium text-slate-700">Name</span>
                            <input
                                v-model="name"
                                required
                                class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                            >
                        </label>

                        <label class="mt-4 flex items-center gap-2 text-sm font-medium text-slate-700">
                            <input v-model="isPublic" type="checkbox" class="size-4 accent-emerald-600">
                            Publicly shareable
                        </label>

                        <button
                            type="submit"
                            :disabled="saving"
                            class="mt-4 w-full rounded-lg border border-slate-300 px-4 py-2.5 font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-60"
                        >
                            {{ saving ? 'Saving...' : 'Save settings' }}
                        </button>

                        <div v-if="wishlist.is_public && publicUrl" class="mt-4">
                            <p class="mb-2 text-sm font-medium text-slate-700">Public link</p>
                            <RouterLink
                                :to="{ name: 'shared-wishlist', params: { token: wishlist.share_token } }"
                                class="block truncate text-sm text-emerald-600 hover:underline"
                            >
                                {{ publicUrl }}
                            </RouterLink>
                        </div>

                        <p
                            v-for="message in errors.form"
                            :key="message"
                            class="mt-3 text-sm text-red-600"
                        >
                            {{ message }}
                        </p>
                    </form>
                </aside>
            </section>
        </template>
    </main>
</template>
