<script setup>
import { onMounted, ref } from 'vue';
import { CalendarCheck, Plus } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { AUTHOR_NAV_LINKS } from '@/constants/authorLinks';
import api, { extractErrorMessage } from '@/services/api';
import { useToastStore } from '@/stores/toast';
import { formatDate, formatPrice } from '@/utils/formatters';

const toast = useToastStore();
const orders = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/author/promotions');
        orders.value = data.data || [];
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load your promotions.'));
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <DashboardShell
        title="My Promotions"
        subtitle="Track all of your booked book promotion campaigns."
        :links="AUTHOR_NAV_LINKS"
    >
        <div class="mb-6 flex items-center justify-between">
            <p class="text-sm text-slate-600">
                Total booked campaigns: <strong class="text-slate-900">{{ orders.length }}</strong>
            </p>
            <RouterLink
                to="/author/promotions"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
            >
                <Plus class="h-4 w-4" />
                Book Promotion
            </RouterLink>
        </div>

        <div v-if="loading" class="h-64 animate-pulse rounded-2xl bg-slate-200" />

        <div v-else-if="orders.length" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">Book</th>
                            <th class="px-6 py-3.5">Plan</th>
                            <th class="px-6 py-3.5">Promotion Date</th>
                            <th class="px-6 py-3.5">Amount</th>
                            <th class="px-6 py-3.5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="order in orders" :key="order.id" class="hover:bg-slate-50/60">
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ order.book?.title || 'Deleted Book' }}
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ order.plan?.name }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ formatDate(order.promotion_date) }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                {{ formatPrice(order.amount) }}
                            </td>
                            <td class="px-6 py-4">
                                <StatusBadge :status="order.status" :label="order.status_label" />
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="rounded-3xl border border-dashed border-slate-300 bg-white p-14 text-center">
            <CalendarCheck class="mx-auto h-10 w-10 text-slate-400" />
            <h2 class="mt-3 font-serif text-xl font-bold text-slate-900">No promotions booked yet</h2>
            <p class="mt-1 text-sm text-slate-500">Pick one of our 4 promotion plans to boost your book's visibility.</p>
            <RouterLink
                to="/author/promotions"
                class="mt-5 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white"
            >
                Explore Plans
            </RouterLink>
        </div>
    </DashboardShell>
</template>
