<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { BookMarked, Menu, X, LogOut, LayoutDashboard, ShieldCheck, UserCog } from 'lucide-vue-next';
import { useAuthStore } from '@/stores/auth';
import { useToastStore } from '@/stores/toast';

const router = useRouter();
const auth = useAuthStore();
const toast = useToastStore();
const mobileOpen = ref(false);

async function handleLogout() {
    await auth.logout();
    mobileOpen.value = false;
    toast.success('You have been logged out.');
    router.push('/');
}
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-8">
                <RouterLink to="/" class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-900 text-amber-400 shadow-xs">
                        <BookMarked class="h-5 w-5" />
                    </div>
                    <div class="leading-none">
                        <span class="font-serif text-xl font-bold tracking-tight text-slate-900">CraveBooks</span>
                    </div>
                </RouterLink>

                <nav class="hidden items-center gap-1 md:flex">
                    <RouterLink
                        to="/"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                        active-class="bg-slate-100 text-slate-900 font-semibold"
                        exact-active-class="bg-slate-100 text-slate-900 font-semibold"
                    >
                        Home
                    </RouterLink>
                    <RouterLink
                        to="/books"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                        active-class="bg-slate-100 text-slate-900 font-semibold"
                    >
                        Books
                    </RouterLink>
                    <RouterLink
                        to="/contact"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                        active-class="bg-slate-100 text-slate-900 font-semibold"
                    >
                        Contact Us
                    </RouterLink>
                </nav>
            </div>

            <div class="hidden items-center gap-3 md:flex">
                <template v-if="auth.isAuthenticated.value">
                    <RouterLink
                        v-if="auth.isAuthor.value"
                        to="/author/books"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 px-3.5 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100"
                    >
                        <LayoutDashboard class="h-4 w-4" />
                        Author Dashboard
                    </RouterLink>

                    <RouterLink
                        v-if="auth.isAdmin.value"
                        to="/admin/authors"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-amber-50 px-3.5 py-2 text-sm font-semibold text-amber-800 transition hover:bg-amber-100"
                    >
                        <ShieldCheck class="h-4 w-4" />
                        Admin Dashboard
                    </RouterLink>

                    <div class="flex items-center gap-2.5 border-l border-slate-200 pl-3">
                        <RouterLink
                            to="/profile"
                            title="Profile & Password Settings"
                            class="flex items-center gap-2 rounded-xl px-2.5 py-1.5 transition hover:bg-slate-100"
                        >
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-slate-900 text-xs font-bold text-amber-400">
                                <img
                                    v-if="auth.user.value?.avatar_url"
                                    :src="auth.user.value.avatar_url"
                                    :alt="auth.user.value?.name"
                                    class="h-full w-full object-cover"
                                />
                                <span v-else>{{ (auth.user.value?.name || 'U').charAt(0).toUpperCase() }}</span>
                            </div>
                            <div class="text-left leading-tight">
                                <p class="text-xs font-semibold text-slate-900">{{ auth.user.value?.name }}</p>
                                <p class="text-[11px] uppercase tracking-wider text-slate-500">{{ auth.user.value?.role }}</p>
                            </div>
                        </RouterLink>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                            @click="handleLogout"
                        >
                            <LogOut class="h-3.5 w-3.5" />
                            Logout
                        </button>
                    </div>
                </template>

                <template v-else>
                    <RouterLink
                        to="/login"
                        class="rounded-lg px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                    >
                        Log in
                    </RouterLink>
                    <RouterLink
                        to="/register"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-600"
                    >
                        Author Sign Up
                    </RouterLink>
                </template>
            </div>

            <button
                type="button"
                class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden"
                @click="mobileOpen = !mobileOpen"
            >
                <X v-if="mobileOpen" class="h-6 w-6" />
                <Menu v-else class="h-6 w-6" />
            </button>
        </div>

        <div v-if="mobileOpen" class="border-t border-slate-200 bg-white px-4 py-4 md:hidden">
            <div class="flex flex-col gap-1">
                <RouterLink to="/" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100" @click="mobileOpen = false">
                    Home
                </RouterLink>
                <RouterLink to="/books" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100" @click="mobileOpen = false">
                    Books
                </RouterLink>
                <RouterLink to="/contact" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100" @click="mobileOpen = false">
                    Contact Us
                </RouterLink>

                <div class="my-2 border-t border-slate-100" />

                <template v-if="auth.isAuthenticated.value">
                    <RouterLink
                        v-if="auth.isAuthor.value"
                        to="/author/books"
                        class="rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700"
                        @click="mobileOpen = false"
                    >
                        Author Dashboard
                    </RouterLink>
                    <RouterLink
                        v-if="auth.isAdmin.value"
                        to="/admin/authors"
                        class="rounded-lg bg-amber-50 px-3 py-2 text-sm font-semibold text-amber-800"
                        @click="mobileOpen = false"
                    >
                        Admin Dashboard
                    </RouterLink>
                    <RouterLink
                        to="/profile"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                        @click="mobileOpen = false"
                    >
                        <UserCog class="h-4 w-4" />
                        Profile &amp; Password
                    </RouterLink>
                    <button
                        type="button"
                        class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-50"
                        @click="handleLogout"
                    >
                        <LogOut class="h-4 w-4" />
                        Logout ({{ auth.user.value?.name }})
                    </button>
                </template>
                <template v-else>
                    <RouterLink to="/login" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100" @click="mobileOpen = false">
                        Log in
                    </RouterLink>
                    <RouterLink to="/register" class="rounded-lg bg-slate-900 px-3 py-2 text-center text-sm font-semibold text-white" @click="mobileOpen = false">
                        Author Sign Up
                    </RouterLink>
                </template>
            </div>
        </div>
    </header>
</template>
