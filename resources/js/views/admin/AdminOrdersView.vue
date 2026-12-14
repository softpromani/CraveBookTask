<script setup>
import { onMounted, ref } from 'vue';
import { Receipt } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import AdminStatsBar from '@/components/AdminStatsBar.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { ADMIN_NAV_LINKS } from '@/constants/adminLinks';
import api, { extractErrorMessage } from '@/services/api';
import { useToastStore } from '@/stores/toast';
import { formatDate, formatPrice } from '@/utils/formatters';

const toast = useToastStore();
const orders = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/orders');
        orders.value = data.data || [];
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load promotion orders.'));
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <DashboardShell
        title="Promotion Orders"
        subtitle="Review every author promotion booking across the platform."
        :links="ADMIN_NAV_LINKS"
    >
        <AdminStatsBar />

        <div v-if="loading" class="h-64 animate-pulse rounded-2xl bg-slate-200" />

        <div v-else-if="orders.length" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-serif text-lg font-bold text-slate-900">All Orders ({{ orders.length }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Author</th>
                            <th class="px-6 py-3.5">Book</th>
                            <th class="px-6 py-3.5">Plan</th>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Amount</th>
                            <th class="px-6 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="order in orders" :key="order.id" class="hover:bg-slate-50/60">
                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-900">{{ order.author?.name }}</p>
                                <p class="text-xs text-slate-500">{{ order.author?.email }}</p>
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ order.book?.title || 'Deleted Book' }}</td>
                            <td class="px-6 py-4 text-slate-700">{{ order.plan?.name }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ formatDate(order.promotion_date) }}</td>
                            <td class="px-6 py-4 font-bold text-slate-900">{{ formatPrice(order.amount) }}</td>
                            <td class="px-6 py-4">
                                <StatusBadge :status="order.status" :label="order.status_label" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="rounded-3xl border border-dashed border-slate-300 bg-white p-14 text-center">
            <Receipt class="mx-auto h-10 w-10 text-slate-400" />
            <p class="mt-3 text-sm text-slate-500">No promotion orders yet.</p>
        </div>
    </DashboardShell>
</template>
