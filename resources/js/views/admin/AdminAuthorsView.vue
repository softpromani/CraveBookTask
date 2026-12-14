<script setup>
import { onMounted, ref } from 'vue';
import { Users } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import AdminStatsBar from '@/components/AdminStatsBar.vue';
import { ADMIN_NAV_LINKS } from '@/constants/adminLinks';
import api, { extractErrorMessage } from '@/services/api';
import { useToastStore } from '@/stores/toast';
import { formatDate } from '@/utils/formatters';

const toast = useToastStore();
const authors = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/authors');
        authors.value = data.data || [];
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load authors list.'));
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <DashboardShell
        title="Admin Dashboard"
        subtitle="Manage registered authors, promotion orders, contact inquiries, and newsletter subscribers."
        :links="ADMIN_NAV_LINKS"
    >
        <AdminStatsBar />

        <div v-if="loading" class="h-64 animate-pulse rounded-2xl bg-slate-200" />

        <div v-else-if="authors.length" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-serif text-lg font-bold text-slate-900">All Authors ({{ authors.length }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Author Name</th>
                            <th class="px-6 py-3.5">Email</th>
                            <th class="px-6 py-3.5">Books Published</th>
                            <th class="px-6 py-3.5">Promo Orders</th>
                            <th class="px-6 py-3.5">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="author in authors" :key="author.id" class="hover:bg-slate-50/60">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ author.name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ author.email }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-bold text-indigo-700">
                                    {{ author.books_count }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ author.promotion_orders_count }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ formatDate(author.created_at) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="rounded-3xl border border-dashed border-slate-300 bg-white p-14 text-center">
            <Users class="mx-auto h-10 w-10 text-slate-400" />
            <p class="mt-3 text-sm text-slate-500">No authors registered yet.</p>
        </div>
    </DashboardShell>
</template>
