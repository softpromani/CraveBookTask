<script setup>
import { onMounted, ref } from 'vue';
import { MessageSquare, Send, X, CheckCircle2 } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import AdminStatsBar from '@/components/AdminStatsBar.vue';
import StatusBadge from '@/components/StatusBadge.vue';
import { ADMIN_NAV_LINKS } from '@/constants/adminLinks';
import api, { extractErrorMessage, extractFieldErrors } from '@/services/api';
import { useToastStore } from '@/stores/toast';
import { formatDateTime } from '@/utils/formatters';

const toast = useToastStore();
const inquiries = ref([]);
const loading = ref(true);

const activeInquiry = ref(null);
const replyText = ref('');
const replyError = ref('');
const sending = ref(false);

async function fetchInquiries() {
    loading.value = true;
    try {
        const { data } = await api.get('/admin/inquiries');
        inquiries.value = data.data || [];
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load contact inquiries.'));
    } finally {
        loading.value = false;
    }
}

onMounted(fetchInquiries);

function openReplyModal(inquiry) {
    activeInquiry.value = inquiry;
    replyText.value = inquiry.admin_reply || '';
    replyError.value = '';
}

async function handleReply() {
    replyError.value = '';
    if (replyText.value.trim().length < 5) {
        replyError.value = 'Please write a reply of at least 5 characters.';
        return;
    }

    sending.value = true;
    try {
        const { data } = await api.post(`/admin/inquiries/${activeInquiry.value.id}/reply`, {
            reply: replyText.value.trim(),
        });
        const updated = data.inquiry;
        inquiries.value = inquiries.value.map((item) => (item.id === updated.id ? updated : item));
        activeInquiry.value = null;
        replyText.value = '';
        toast.success('Reply emailed and inquiry marked as Replied.');
    } catch (error) {
        const fields = extractFieldErrors(error);
        replyError.value = fields.reply?.[0] || extractErrorMessage(error, 'Failed to send reply.');
    } finally {
        sending.value = false;
    }
}
</script>

<template>
    <DashboardShell
        title="Contact Inquiries"
        subtitle="Read messages from visitors and reply directly via email."
        :links="ADMIN_NAV_LINKS"
    >
        <AdminStatsBar />

        <div v-if="loading" class="space-y-4">
            <div v-for="n in 3" :key="n" class="h-36 animate-pulse rounded-2xl bg-slate-200" />
        </div>

        <div v-else-if="inquiries.length" class="space-y-4">
            <div
                v-for="inquiry in inquiries"
                :key="inquiry.id"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs"
            >
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="font-serif text-lg font-bold text-slate-900">{{ inquiry.name }}</h2>
                            <span class="text-sm text-slate-500">&lt;{{ inquiry.email }}&gt;</span>
                            <StatusBadge :status="inquiry.status" :label="inquiry.status_label" />
                        </div>
                        <p class="mt-1 text-xs text-slate-400">Submitted {{ formatDateTime(inquiry.created_at) }}</p>
                    </div>

                    <button
                        v-if="inquiry.status !== 'replied'"
                        type="button"
                        class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700"
                        @click="openReplyModal(inquiry)"
                    >
                        <Send class="h-3.5 w-3.5" />
                        Reply by Email
                    </button>
                    <span v-else class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                        <CheckCircle2 class="h-4 w-4" />
                        Replied {{ formatDateTime(inquiry.replied_at) }}
                    </span>
                </div>

                <p class="mt-4 whitespace-pre-line rounded-xl bg-stone-50 p-4 text-sm leading-relaxed text-slate-700">
                    {{ inquiry.message }}
                </p>

                <div v-if="inquiry.admin_reply" class="mt-3 rounded-xl border-l-4 border-emerald-500 bg-emerald-50/70 p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">Admin Reply Sent</p>
                    <p class="mt-1 whitespace-pre-line text-sm text-emerald-950">{{ inquiry.admin_reply }}</p>
                </div>
            </div>
        </div>

        <div v-else class="rounded-3xl border border-dashed border-slate-300 bg-white p-14 text-center">
            <MessageSquare class="mx-auto h-10 w-10 text-slate-400" />
            <p class="mt-3 text-sm text-slate-500">No contact inquiries received yet.</p>
        </div>

        <!-- Reply Modal -->
        <div v-if="activeInquiry" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <h2 class="font-serif text-2xl font-bold text-slate-900">Reply to {{ activeInquiry.name }}</h2>
                        <p class="text-xs text-slate-500">Email will be sent to {{ activeInquiry.email }}</p>
                    </div>
                    <button type="button" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100" @click="activeInquiry = null">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <div class="mt-4 rounded-xl bg-stone-50 p-3.5 text-xs leading-relaxed text-slate-600">
                    <span class="font-bold text-slate-800">Original message:</span> {{ activeInquiry.message }}
                </div>

                <form class="mt-4 space-y-4" novalidate @submit.prevent="handleReply">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800">Your Email Reply</label>
                        <textarea
                            v-model="replyText"
                            rows="5"
                            placeholder="Write your response..."
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                        />
                        <p v-if="replyError" class="mt-1 text-xs font-medium text-rose-600">{{ replyError }}</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                        <button
                            type="button"
                            class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700"
                            @click="activeInquiry = null"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="sending"
                            class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-indigo-600 disabled:opacity-60"
                        >
                            <Send class="h-4 w-4" />
                            {{ sending ? 'Sending Email...' : 'Send Reply & Mark Replied' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </DashboardShell>
</template>
