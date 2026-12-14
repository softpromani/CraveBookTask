<script setup>
import { reactive, ref } from 'vue';
import { Send, CheckCircle2, Mail, MessageSquare } from 'lucide-vue-next';
import api, { extractErrorMessage, extractFieldErrors } from '@/services/api';
import { useToastStore } from '@/stores/toast';

const toast = useToastStore();

const form = reactive({
    name: '',
    email: '',
    message: '',
});

const errors = ref({});
const submitting = ref(false);
const submitted = ref(false);

function validateClient() {
    const next = {};
    if (form.name.trim().length < 2) {
        next.name = ['Please enter your name (at least 2 characters).'];
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
        next.email = ['Please enter a valid email address.'];
    }
    if (form.message.trim().length < 10) {
        next.message = ['Please write a message of at least 10 characters.'];
    }
    errors.value = next;
    return Object.keys(next).length === 0;
}

async function handleSubmit() {
    submitted.value = false;
    if (!validateClient()) return;

    submitting.value = true;
    try {
        await api.post('/contact', {
            name: form.name.trim(),
            email: form.email.trim(),
            message: form.message.trim(),
        });
        submitted.value = true;
        form.name = '';
        form.email = '';
        form.message = '';
        errors.value = {};
        toast.success('Inquiry submitted! Our team will reply via email.');
    } catch (error) {
        errors.value = extractFieldErrors(error);
        toast.error(extractErrorMessage(error, 'Unable to send your message.'));
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Get in Touch</p>
                <h1 class="mt-1 font-serif text-4xl font-bold text-slate-900">Contact Us</h1>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Have questions about promoting your book, bulk launch campaigns, or reader partnerships? Send us a note and our editorial team will reply directly to your email.
                </p>

                <div class="mt-8 space-y-4 rounded-2xl border border-slate-200 bg-white p-6">
                    <div class="flex items-start gap-3">
                        <Mail class="mt-0.5 h-5 w-5 text-indigo-600" />
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Direct Email Support</p>
                            <p class="text-xs text-slate-500">support@cravebooks.com</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <MessageSquare class="mt-0.5 h-5 w-5 text-indigo-600" />
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Fast Turnaround</p>
                            <p class="text-xs text-slate-500">All inquiries are tracked in our Admin portal and answered by email.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                    <div
                        v-if="submitted"
                        class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900"
                    >
                        <CheckCircle2 class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                        <div>
                            <p class="text-sm font-bold">Message received!</p>
                            <p class="mt-0.5 text-xs text-emerald-800">Thank you for reaching out. An administrator will respond to your email shortly.</p>
                        </div>
                    </div>

                    <form class="space-y-5" novalidate @submit.prevent="handleSubmit">
                        <div>
                            <label class="block text-sm font-semibold text-slate-800">Full Name</label>
                            <input
                                v-model="form.name"
                                type="text"
                                placeholder="Jane Doe"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            />
                            <p v-if="errors.name" class="mt-1 text-xs font-medium text-rose-600">{{ errors.name[0] }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-800">Email Address</label>
                            <input
                                v-model="form.email"
                                type="email"
                                placeholder="jane@example.com"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            />
                            <p v-if="errors.email" class="mt-1 text-xs font-medium text-rose-600">{{ errors.email[0] }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-800">Message</label>
                            <textarea
                                v-model="form.message"
                                rows="5"
                                placeholder="Tell us how we can help..."
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                            />
                            <p v-if="errors.message" class="mt-1 text-xs font-medium text-rose-600">{{ errors.message[0] }}</p>
                        </div>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <Send class="h-4 w-4" />
                            {{ submitting ? 'Sending...' : 'Send Message' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>
