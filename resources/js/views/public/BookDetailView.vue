<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import { ArrowLeft, BookOpen, User, Sparkles } from 'lucide-vue-next';
import api, { extractErrorMessage } from '@/services/api';
import { formatDate, formatPrice } from '@/utils/formatters';
import { useToastStore } from '@/stores/toast';

const route = useRoute();
const toast = useToastStore();

const book = ref(null);
const loading = ref(true);
const notFound = ref(false);

onMounted(async () => {
    try {
        const { data } = await api.get(`/books/${route.params.id}`);
        book.value = data.data || data;
    } catch (error) {
        if (error.response?.status === 404) {
            notFound.value = true;
        } else {
            toast.error(extractErrorMessage(error, 'Failed to load book details.'));
        }
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <RouterLink to="/books" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-slate-900">
            <ArrowLeft class="h-4 w-4" />
            Back to all books
        </RouterLink>

        <div v-if="loading" class="mt-8 grid gap-8 md:grid-cols-12">
            <div class="aspect-[5/7] animate-pulse rounded-2xl bg-slate-200 md:col-span-5" />
            <div class="space-y-4 md:col-span-7">
                <div class="h-10 w-3/4 animate-pulse rounded-lg bg-slate-200" />
                <div class="h-5 w-1/3 animate-pulse rounded-lg bg-slate-200" />
                <div class="h-36 animate-pulse rounded-lg bg-slate-200" />
            </div>
        </div>

        <div v-else-if="notFound" class="mt-10 rounded-2xl border border-slate-200 bg-white p-12 text-center">
            <h1 class="font-serif text-2xl font-bold text-slate-900">Book not found</h1>
            <p class="mt-2 text-sm text-slate-600">This book may have been removed by its author.</p>
            <RouterLink to="/books" class="mt-6 inline-flex rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white">
                Browse Catalog
            </RouterLink>
        </div>

        <div v-else-if="book" class="mt-8 grid gap-10 rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-10 md:grid-cols-12">
            <div class="md:col-span-5">
                <div class="aspect-[5/7] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 shadow-md">
                    <img v-if="book.cover_url" :src="book.cover_url" :alt="book.title" class="h-full w-full object-cover" />
                    <div v-else class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-800 to-indigo-900 p-8 text-center text-white">
                        <BookOpen class="mb-3 h-12 w-12 text-indigo-300" />
                        <span class="font-serif text-xl font-bold">{{ book.title }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between md:col-span-7">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            v-if="book.is_featured"
                            class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900"
                        >
                            <Sparkles class="h-3.5 w-3.5" />
                            Featured Title
                        </span>
                        <span class="text-xs text-slate-400">Listed {{ formatDate(book.created_at) }}</span>
                    </div>

                    <h1 class="mt-4 font-serif text-3xl font-bold leading-tight text-slate-900 sm:text-4xl">
                        {{ book.title }}
                    </h1>

                    <div class="mt-3 flex items-center gap-2 text-sm text-slate-600">
                        <User class="h-4 w-4 text-slate-400" />
                        <span>By <strong class="text-slate-900">{{ book.author?.name }}</strong></span>
                    </div>

                    <div class="mt-6 inline-flex items-baseline gap-2 rounded-2xl bg-stone-100 px-5 py-3">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">List Price</span>
                        <span class="text-2xl font-bold text-slate-900">{{ formatPrice(book.price) }}</span>
                    </div>

                    <div class="mt-8 border-t border-slate-100 pt-6">
                        <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400">Synopsis</h2>
                        <p class="mt-3 whitespace-pre-line text-base leading-relaxed text-slate-700">
                            {{ book.description }}
                        </p>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3 border-t border-slate-100 pt-6">
                    <RouterLink
                        to="/books"
                        class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Explore More Books
                    </RouterLink>
                    <RouterLink
                        to="/contact"
                        class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-600"
                    >
                        Inquire About This Title
                    </RouterLink>
                </div>
            </div>
        </div>
    </div>
</template>
