<script setup>
import { computed, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { UserPlus, CheckCircle2 } from 'lucide-vue-next';
import PasswordInput from '@/components/PasswordInput.vue';
import { useAuthStore } from '@/stores/auth';
import { useToastStore } from '@/stores/toast';
import { extractErrorMessage, extractFieldErrors } from '@/services/api';

const router = useRouter();
const auth = useAuthStore();
const toast = useToastStore();

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const errors = ref({});
const submitting = ref(false);

const passwordsMatch = computed(
    () => Boolean(form.password_confirmation) && form.password === form.password_confirmation
);

function validateClient() {
    const next = {};
    if (form.name.trim().length < 2) {
        next.name = ['Name must be at least 2 characters.'];
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
        next.email = ['Please enter a valid email address.'];
    }
    if (form.password.length < 8) {
        next.password = ['Password must be at least 8 characters.'];
    }
    if (form.password !== form.password_confirmation) {
        next.password_confirmation = ['Password confirmation does not match.'];
    }
    errors.value = next;
    return Object.keys(next).length === 0;
}

async function handleSubmit() {
    if (!validateClient()) return;

    submitting.value = true;
    try {
        await auth.register({
            name: form.name.trim(),
            email: form.email.trim(),
            password: form.password,
            password_confirmation: form.password_confirmation,
        });
        toast.success('Author account created! Welcome to CraveBooks.');
        router.push('/author/books');
    } catch (error) {
        errors.value = extractFieldErrors(error);
        toast.error(extractErrorMessage(error, 'Could not complete registration.'));
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <div class="mx-auto flex max-w-md flex-col justify-center px-4 py-16 sm:px-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-8 shadow-xs">
            <div class="text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white">
                    <UserPlus class="h-6 w-6" />
                </div>
                <h1 class="mt-4 font-serif text-3xl font-bold text-slate-900">Author Registration</h1>
                <p class="mt-1 text-sm text-slate-600">Publish your books and launch promotion campaigns.</p>
            </div>

            <form class="mt-8 space-y-4" novalidate @submit.prevent="handleSubmit">
                <div>
                    <label class="block text-sm font-semibold text-slate-800">Full Name</label>
                    <input
                        v-model="form.name"
                        type="text"
                        placeholder="Alex Morgan"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    />
                    <p v-if="errors.name" class="mt-1 text-xs font-medium text-rose-600">{{ errors.name[0] }}</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-800">Email Address</label>
                    <input
                        v-model="form.email"
                        type="email"
                        placeholder="alex@example.com"
                        class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    />
                    <p v-if="errors.email" class="mt-1 text-xs font-medium text-rose-600">{{ errors.email[0] }}</p>
                </div>

                <PasswordInput
                    v-model="form.password"
                    label="Password"
                    placeholder="At least 8 characters"
                    autocomplete="new-password"
                    :show-strength="true"
                    :error="errors.password?.[0]"
                />

                <div>
                    <PasswordInput
                        v-model="form.password_confirmation"
                        label="Confirm Password"
                        placeholder="Repeat password"
                        autocomplete="new-password"
                        :error="errors.password_confirmation?.[0]"
                    />
                    <p
                        v-if="form.password_confirmation && !errors.password_confirmation"
                        class="mt-1 flex items-center gap-1 text-xs font-medium"
                        :class="passwordsMatch ? 'text-emerald-600' : 'text-rose-600'"
                    >
                        <CheckCircle2 v-if="passwordsMatch" class="h-3.5 w-3.5" />
                        {{ passwordsMatch ? 'Passwords match' : 'Passwords do not match' }}
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600 disabled:opacity-60"
                >
                    {{ submitting ? 'Creating Account...' : 'Create Author Account' }}
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600">
                Already have an account?
                <RouterLink to="/login" class="font-semibold text-indigo-600 hover:underline">Sign in</RouterLink>
            </p>
        </div>
    </div>
</template>
