<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { LogIn, KeyRound } from 'lucide-vue-next';
import { useAuthStore } from '@/stores/auth';
import { useToastStore } from '@/stores/toast';
import { extractErrorMessage, extractFieldErrors } from '@/services/api';

const router = useRouter();
const auth = useAuthStore();
const toast = useToastStore();

const form = reactive({
    email: '',
    password: '',
});

const errors = ref({});
const submitting = ref(false);

function fillDemo(email, password) {
    form.email = email;
    form.password = password;
    errors.value = {};
}

function validateClient() {
    const next = {};
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
        next.email = ['Please enter a valid email address.'];
    }
    if (!form.password) {
        next.password = ['Please enter your password.'];
    }
    errors.value = next;
    return Object.keys(next).length === 0;
}

async function handleSubmit() {
    if (!validateClient()) return;

    submitting.value = true;
    try {
        const user = await auth.login({
            email: form.email.trim(),
            password: form.password,
        });
        toast.success(`Welcome back, ${user.name}!`);
        router.push(user.role === 'admin' ? '/admin/authors' : '/author/books');
    } catch (error) {
        errors.value = extractFieldErrors(error);
        toast.error(extractErrorMessage(error, 'Invalid login credentials.'));
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="mx-auto flex max-w-md flex-col justify-center px-4 py-16 sm:px-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xs">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-amber-400">
                    <KeyRound class="h-6 w-6" />
                </div>
                <h1 class="mt-4 font-serif text-3xl font-bold text-slate-900">Sign in to CraveBooks</h1>
                <p class="mt-1 text-sm text-slate-600">Access your Author or Admin dashboard.</p>
            </div>

            <form class="mt-8 space-y-5" novalidate @submit.prevent="handleSubmit">
                <div>
                    <label class="block text-sm font-semibold text-slate-800">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="you@cravebooks.com"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    />
                    <p v-if="errors.email" class="mt-1 text-xs font-medium text-rose-600">{{ errors.email[0] }}</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-800">Password</label>
                    <input
                        v-model="form.password"
                        type="password"
                        placeholder="••••••••"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    />
                    <p v-if="errors.password" class="mt-1 text-xs font-medium text-rose-600">{{ errors.password[0] }}</p>
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600 disabled:opacity-60"
                >
                    <LogIn class="h-4 w-4" />
                    {{ submitting ? 'Signing in...' : 'Sign in' }}
                </button>
            </form>

            <!-- Demo Quick Fill -->
            <div class="mt-6 rounded-2xl border border-slate-200 bg-stone-50 p-4">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Seeded Demo Accounts</p>
                <div class="mt-2.5 grid grid-cols-2 gap-2">
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-left text-xs transition hover:border-indigo-300"
                        @click="fillDemo('admin@cravebooks.com', 'Password123!')"
                    >
                        <span class="block font-bold text-slate-900">Admin</span>
                        <span class="text-[11px] text-slate-500">admin@cravebooks.com</span>
                    </button>
                    <button
                        type="button"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-left text-xs transition hover:border-indigo-300"
                        @click="fillDemo('elena@cravebooks.com', 'Password123!')"
                    >
                        <span class="block font-bold text-slate-900">Author</span>
                        <span class="text-[11px] text-slate-500">elena@cravebooks.com</span>
                    </button>
                </div>
            </div>

            <p class="mt-6 text-center text-sm text-slate-600">
                New author?
                <RouterLink to="/register" class="font-semibold text-indigo-600 hover:underline">Create an account</RouterLink>
            </p>
        </div>
    </div>
</template>
