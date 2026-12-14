<script setup>
import { onMounted, ref } from 'vue';
import { Mail } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import AdminStatsBar from '@/components/AdminStatsBar.vue';
import { ADMIN_NAV_LINKS } from '@/constants/adminLinks';
import api, { extractErrorMessage } from '@/services/api';
import { useToastStore } from '@/stores/toast';
import { formatDateTime } from '@/utils/formatters';

const toast = useToastStore();
const subscribers = ref([]);
const loading = ref(true);

onMounted(async () => {
    try {
        const { data } = await api.get('/admin/subscribers');
        subscribers.value = data.data || [];
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load newsletter subscribers.'));
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <DashboardShell
        title="Newsletter Subscribers"
        subtitle="Readers subscribed from the CraveBooks homepage newsletter form."
        :links="ADMIN_NAV_LINKS"
    >
        <AdminStatsBar />

        <div v-if="loading" class="h-64 animate-pulse rounded-2xl bg-slate-200" />

        <div v-else-if="subscribers.length" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            <div class="border-b border-slate-100 px-6 py-4">
                <h2 class="font-serif text-lg font-bold text-slate-900">Subscribers ({{ subscribers.length }})</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3.5">#</th>
                            <th class="px-6 py-3.5">Email Address</th>
                            <th class="px-6 py-3.5">Date Subscribed</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="(sub, idx) in subscribers" :key="sub.id" class="hover:bg-slate-50/60">
                            <td class="px-6 py-4 text-slate-400">{{ idx + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ sub.email }}</td>
                            <td class="px-6 py-4 text-slate-600">{{ formatDateTime(sub.subscribed_at) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-else class="rounded-3xl border border-dashed border-slate-300 bg-white p-14 text-center">
            <Mail class="mx-auto h-10 w-10 text-slate-400" />
            <p class="mt-3 text-sm text-slate-500">No newsletter subscribers yet.</p>
        </div>
    </DashboardShell>
</template>
