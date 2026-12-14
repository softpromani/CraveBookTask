<script setup>
import { computed, onMounted, ref } from 'vue';
import { Search, BookOpen } from 'lucide-vue-next';
import api, { extractErrorMessage } from '@/services/api';
import BookCard from '@/components/BookCard.vue';
import { useToastStore } from '@/stores/toast';

const toast = useToastStore();
const books = ref([]);
const search = ref('');
const loading = ref(true);

const filteredBooks = computed(() => {
    const q = search.value.trim().toLowerCase();
    if (!q) return books.value;
    return books.value.filter(
        (b) =>
            b.title.toLowerCase().includes(q) ||
            (b.author?.name || '').toLowerCase().includes(q)
    );
});

onMounted(async () => {
    try {
        const { data } = await api.get('/books');
        books.value = data.data || [];
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Could not load books catalog.'));
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-8 md:flex-row md:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Discovery Catalog</p>
                <h1 class="mt-1 font-serif text-4xl font-bold text-slate-900">All Books</h1>
                <p class="mt-2 text-sm text-slate-600">Browse every title published by independent authors on CraveBooks.</p>
            </div>

            <div class="relative w-full md:w-80">
                <Search class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                <input
                    v-model="search"
                    type="search"
                    placeholder="Search by title or author..."
                    class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                />
            </div>
        </div>

        <div v-if="loading" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <div v-for="n in 8" :key="n" class="h-96 animate-pulse rounded-2xl bg-slate-200" />
        </div>

        <div v-else-if="filteredBooks.length" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            <BookCard v-for="book in filteredBooks" :key="book.id" :book="book" />
        </div>

        <div v-else class="mt-12 rounded-2xl border border-dashed border-slate-300 bg-white p-14 text-center">
            <BookOpen class="mx-auto h-10 w-10 text-slate-400" />
            <h2 class="mt-3 font-serif text-xl font-semibold text-slate-800">No books match your search</h2>
            <p class="mt-1 text-sm text-slate-500">Try clearing the filter or check back for new releases.</p>
        </div>
    </div>
</template>
