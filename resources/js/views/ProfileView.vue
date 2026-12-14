<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import { User, Upload, Save, KeyRound, CheckCircle2 } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { AUTHOR_NAV_LINKS } from '@/constants/authorLinks';
import { ADMIN_NAV_LINKS } from '@/constants/adminLinks';
import api, { extractErrorMessage, extractFieldErrors } from '@/services/api';
import { useAuthStore } from '@/stores/auth';
import { useToastStore } from '@/stores/toast';

const auth = useAuthStore();
const toast = useToastStore();

const navLinks = computed(() => (auth.isAdmin.value ? ADMIN_NAV_LINKS : AUTHOR_NAV_LINKS));

const profileForm = reactive({
    name: '',
    email: '',
    bio: '',
    website: '',
    avatar_file: null,
    avatar_preview: '',
    remove_avatar: false,
});

const profileErrors = ref({});
const savingProfile = ref(false);

const passwordForm = reactive({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const passwordErrors = ref({});
const savingPassword = ref(false);

const passwordsMatch = computed(
    () => Boolean(passwordForm.password_confirmation) && passwordForm.password === passwordForm.password_confirmation
);

function syncFromUser(user) {
    if (!user) return;
    profileForm.name = user.name || '';
    profileForm.email = user.email || '';
    profileForm.bio = user.bio || '';
    profileForm.website = user.website || '';
    profileForm.avatar_file = null;
    profileForm.avatar_preview = user.avatar_url || '';
    profileForm.remove_avatar = false;
}

onMounted(async () => {
    syncFromUser(auth.user.value);
    try {
        const { data } = await api.get('/profile');
        const user = data.data || data;
        auth.setUser(user);
        syncFromUser(user);
    } catch {
        // Fallback to cached user
    }
});

function onAvatarChange(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    profileForm.avatar_file = file;
    profileForm.remove_avatar = false;
    profileForm.avatar_preview = URL.createObjectURL(file);
}

function validateProfile() {
    const next = {};
    if (profileForm.name.trim().length < 2) {
        next.name = ['Name must be at least 2 characters.'];
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(profileForm.email.trim())) {
        next.email = ['Please enter a valid email address.'];
    }
    if (profileForm.website.trim() && !/^https?:\/\/.+/i.test(profileForm.website.trim())) {
        next.website = ['Website must start with http:// or https://'];
    }
    profileErrors.value = next;
    return Object.keys(next).length === 0;
}

async function handleSaveProfile() {
    if (!validateProfile()) return;

    savingProfile.value = true;
    profileErrors.value = {};

    const payload = new FormData();
    payload.append('name', profileForm.name.trim());
    payload.append('email', profileForm.email.trim());
    payload.append('bio', profileForm.bio.trim());
    payload.append('website', profileForm.website.trim());
    if (profileForm.avatar_file) {
        payload.append('avatar', profileForm.avatar_file);
    }
    if (profileForm.remove_avatar) {
        payload.append('remove_avatar', '1');
    }
    payload.append('_method', 'PUT');

    try {
        const { data } = await api.post('/profile', payload, {
            headers: { 'Content-Type': 'multipart/form-data' },
        });
        auth.setUser(data.user);
        syncFromUser(data.user);
        toast.success('Profile updated successfully.');
    } catch (error) {
        profileErrors.value = extractFieldErrors(error);
        toast.error(extractErrorMessage(error, 'Failed to update profile.'));
    } finally {
        savingProfile.value = false;
    }
}

function validatePassword() {
    const next = {};
    if (!passwordForm.current_password) {
        next.current_password = ['Please enter your current password.'];
    }
    if (passwordForm.password.length < 8) {
        next.password = ['New password must be at least 8 characters.'];
    }
    if (passwordForm.password !== passwordForm.password_confirmation) {
        next.password_confirmation = ['Password confirmation does not match.'];
    }
    passwordErrors.value = next;
    return Object.keys(next).length === 0;
}

async function handleChangePassword() {
    if (!validatePassword()) return;

    savingPassword.value = true;
    passwordErrors.value = {};

    try {
        await api.put('/profile/password', {
            current_password: passwordForm.current_password,
            password: passwordForm.password,
            password_confirmation: passwordForm.password_confirmation,
        });
        passwordForm.current_password = '';
        passwordForm.password = '';
        passwordForm.password_confirmation = '';
        toast.success('Password changed successfully.');
    } catch (error) {
        passwordErrors.value = extractFieldErrors(error);
        toast.error(extractErrorMessage(error, 'Could not change password.'));
    } finally {
        savingPassword.value = false;
    }
}
</script>

<template>
    <DashboardShell
        title="Profile & Security"
        subtitle="Update your account details, author profile, and password."
        :links="navLinks"
    >
        <div class="grid gap-8 lg:grid-cols-12">
            <!-- Profile Setup Card -->
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-7">
                <div class="flex items-center gap-2.5 border-b border-slate-100 pb-4">
                    <User class="h-5 w-5 text-indigo-600" />
                    <h2 class="font-serif text-xl font-bold text-slate-900">Profile Setup</h2>
                </div>

                <form class="mt-6 space-y-5" novalidate @submit.prevent="handleSaveProfile">
                    <!-- Avatar -->
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-100 text-slate-400">
                            <img v-if="profileForm.avatar_preview" :src="profileForm.avatar_preview" alt="Profile avatar" class="h-full w-full object-cover" />
                            <User v-else class="h-8 w-8" />
                        </div>

                        <div class="space-y-1.5">
                            <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                <Upload class="h-3.5 w-3.5" />
                                Upload Photo
                                <input type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onAvatarChange" />
                            </label>
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-slate-400">JPG, PNG or WEBP up to 2MB</span>
                                <button
                                    v-if="profileForm.avatar_preview"
                                    type="button"
                                    class="text-xs font-medium text-rose-600 hover:underline"
                                    @click="profileForm.avatar_file = null; profileForm.avatar_preview = ''; profileForm.remove_avatar = true"
                                >
                                    Remove
                                </button>
                            </div>
                            <p v-if="profileErrors.avatar" class="text-xs font-medium text-rose-600">{{ profileErrors.avatar[0] }}</p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-800">Full Name</label>
                            <input
                                v-model="profileForm.name"
                                type="text"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                            />
                            <p v-if="profileErrors.name" class="mt-1 text-xs font-medium text-rose-600">{{ profileErrors.name[0] }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-800">Email Address</label>
                            <input
                                v-model="profileForm.email"
                                type="email"
                                class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                            />
                            <p v-if="profileErrors.email" class="mt-1 text-xs font-medium text-rose-600">{{ profileErrors.email[0] }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">Website URL (optional)</label>
                        <input
                            v-model="profileForm.website"
                            type="url"
                            placeholder="https://yourauthorpage.com"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                        />
                        <p v-if="profileErrors.website" class="mt-1 text-xs font-medium text-rose-600">{{ profileErrors.website[0] }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">Bio (optional)</label>
                        <textarea
                            v-model="profileForm.bio"
                            rows="4"
                            placeholder="Share a short bio about your writing or role..."
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                        />
                        <p v-if="profileErrors.bio" class="mt-1 text-xs font-medium text-rose-600">{{ profileErrors.bio[0] }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="savingProfile"
                        class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600 disabled:opacity-60"
                    >
                        <Save class="h-4 w-4" />
                        {{ savingProfile ? 'Saving Profile...' : 'Save Profile' }}
                    </button>
                </form>
            </div>

            <!-- Change Password Card -->
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-5">
                <div class="flex items-center gap-2.5 border-b border-slate-100 pb-4">
                    <KeyRound class="h-5 w-5 text-indigo-600" />
                    <h2 class="font-serif text-xl font-bold text-slate-900">Change Password</h2>
                </div>

                <form class="mt-6 space-y-4" novalidate @submit.prevent="handleChangePassword">
                    <PasswordInput
                        v-model="passwordForm.current_password"
                        label="Current Password"
                        placeholder="Enter current password"
                        autocomplete="current-password"
                        :error="passwordErrors.current_password?.[0]"
                    />

                    <PasswordInput
                        v-model="passwordForm.password"
                        label="New Password"
                        placeholder="At least 8 characters"
                        autocomplete="new-password"
                        :show-strength="true"
                        :error="passwordErrors.password?.[0]"
                    />

                    <div>
                        <PasswordInput
                            v-model="passwordForm.password_confirmation"
                            label="Confirm New Password"
                            placeholder="Repeat new password"
                            autocomplete="new-password"
                            :error="passwordErrors.password_confirmation?.[0]"
                        />
                        <p
                            v-if="passwordForm.password_confirmation && !passwordErrors.password_confirmation"
                            class="mt-1 flex items-center gap-1 text-xs font-medium"
                            :class="passwordsMatch ? 'text-emerald-600' : 'text-rose-600'"
                        >
                            <CheckCircle2 v-if="passwordsMatch" class="h-3.5 w-3.5" />
                            {{ passwordsMatch ? 'Passwords match' : 'Passwords do not match' }}
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="savingPassword"
                        class="mt-2 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 disabled:opacity-60"
                    >
                        <KeyRound class="h-4 w-4" />
                        {{ savingPassword ? 'Updating Password...' : 'Update Password' }}
                    </button>
                </form>
            </div>
        </div>
    </DashboardShell>
</template>
