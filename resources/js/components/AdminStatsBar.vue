<script setup>
import { onMounted, ref } from 'vue';
import api from '@/services/api';
import { formatPrice } from '@/utils/formatters';

const stats = ref(null);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/dashboard');
        stats.value = data.stats;
    } catch {
        // Non-blocking overview bar
    }
});
</script>

<template>
    <div v-if="stats" class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Authors</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ stats.authors_count }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Books</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ stats.books_count }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Promo Revenue</p>
            <p class="mt-1 text-2xl font-bold text-indigo-600">{{ formatPrice(stats.total_revenue) }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Inquiries</p>
            <p class="mt-1 text-2xl font-bold text-amber-600">{{ stats.pending_inquiries_count }}</p>
        </div>
        <div class="col-span-2 rounded-2xl border border-slate-200 bg-white p-4 lg:col-span-1">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Subscribers</p>
            <p class="mt-1 text-2xl font-bold text-emerald-600">{{ stats.subscribers_count }}</p>
        </div>
    </div>
</template>
