<script setup>
import axios from 'axios';
import { computed, onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();

const wishlist = ref(null);
const loading = ref(true);
const notFound = ref(false);

const total = computed(() => wishlist.value?.items?.reduce(
    (sum, item) => sum + Number(item.price),
    0,
) || 0);

async function load() {
    loading.value = true;
    notFound.value = false;

    try {
        const response = await axios.get(`/api/shared/${route.params.token}`);
        wishlist.value = response.data.wishlist;
    } catch (error) {
        if (error.response?.status === 404) {
            notFound.value = true;
        } else {
            throw error;
        }
    } finally {
        loading.value = false;
    }
}

onMounted(load);
</script>

<template>
    <main class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
        <p v-if="loading" class="text-slate-500">Loading wishlist...</p>

        <div
            v-else-if="notFound"
            class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm"
        >
            <h1 class="text-3xl font-bold text-slate-950">Wishlist unavailable</h1>
            <p class="mt-3 text-slate-500">
                This wishlist may be private or the link may be incorrect.
            </p>
        </div>

        <template v-else-if="wishlist">
            <header>
                <p class="text-sm font-semibold text-emerald-600">Shared wishlist</p>
                <h1 class="mt-1 text-4xl font-bold text-slate-950">{{ wishlist.name }}</h1>
            </header>

            <div class="mt-8 space-y-4">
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

                        <span class="shrink-0 font-semibold text-slate-950">
                            £{{ Number(item.price).toFixed(2) }}
                        </span>
                    </div>
                </article>

                <div
                    v-if="!wishlist.items.length"
                    class="rounded-2xl border border-dashed border-slate-300 bg-white py-12 text-center"
                >
                    <p class="text-slate-500">This wishlist has no items yet.</p>
                </div>
            </div>

            <div class="mt-6 rounded-2xl bg-slate-950 p-6 text-white">
                <p class="text-sm text-slate-300">Total</p>
                <p class="mt-1 text-3xl font-bold">£{{ total.toFixed(2) }}</p>
            </div>
        </template>
    </main>
</template>
