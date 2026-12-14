<script setup>
import { onMounted, ref } from 'vue';
import { Sparkles, ArrowRight, Mail, CheckCircle2, BookOpen, Megaphone, Users } from 'lucide-vue-next';
import api, { extractErrorMessage, extractFieldErrors } from '@/services/api';
import BookCard from '@/components/BookCard.vue';
import { formatPrice } from '@/utils/formatters';
import { useToastStore } from '@/stores/toast';
import { useAuthStore } from '@/stores/auth';

const toast = useToastStore();
const auth = useAuthStore();

const featuredBooks = ref([]);
const plans = ref([]);
const stats = ref({ books_count: 0, authors_count: 0, plans_count: 4 });
const loading = ref(true);

const newsletterEmail = ref('');
const newsletterSubmitting = ref(false);
const newsletterSuccess = ref('');
const newsletterError = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get('/home');
        featuredBooks.value = data.featured_books || [];
        plans.value = data.promotion_plans || [];
        if (data.stats) stats.value = data.stats;
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load homepage data.'));
    } finally {
        loading.value = false;
    }
});

async function handleSubscribe() {
    newsletterError.value = '';
    newsletterSuccess.value = '';

    const email = newsletterEmail.value.trim();
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        newsletterError.value = 'Please enter a valid email address.';
        return;
    }

    newsletterSubmitting.value = true;
    try {
        const { data } = await api.post('/newsletter/subscribe', { email });
        newsletterSuccess.value = data.message || 'Subscribed successfully!';
        newsletterEmail.value = '';
        toast.success('Welcome to the CraveBooks newsletter!');
    } catch (error) {
        const fieldErrors = extractFieldErrors(error);
        newsletterError.value = fieldErrors.email?.[0] || extractErrorMessage(error);
    } finally {
        newsletterSubmitting.value = false;
    }
}
</script>

<template>
    <div>
        <!-- Hero Section -->
        <section class="relative overflow-hidden border-b border-slate-200 bg-gradient-to-b from-slate-900 via-slate-900 to-indigo-950 text-white">
            <div class="pointer-events-none absolute inset-0 opacity-20">
                <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-indigo-500 blur-3xl" />
                <div class="absolute -right-24 bottom-0 h-80 w-80 rounded-full bg-amber-500 blur-3xl" />
            </div>

            <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8 lg:py-24">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-amber-300">
                        <Sparkles class="h-3.5 w-3.5" />
                        Book Promotion &amp; Discovery Platform
                    </div>
                    <h1 class="mt-6 font-serif text-4xl font-bold leading-tight tracking-tight text-white sm:text-5xl lg:text-6xl">
                        Put your book in front of readers who actually crave their next read.
                    </h1>
                    <p class="mt-5 text-lg leading-relaxed text-slate-300">
                        CraveBooks connects independent authors with curated reader newsletters, homepage showcases, and targeted launch campaigns—without the guesswork.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <RouterLink
                            to="/books"
                            class="inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-slate-950 shadow-sm transition hover:bg-amber-300"
                        >
                            Browse All Books
                            <ArrowRight class="h-4 w-4" />
                        </RouterLink>

                        <RouterLink
                            v-if="auth.isAuthor.value"
                            to="/author/promotions"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                        >
                            Promote a Book
                        </RouterLink>
                        <RouterLink
                            v-else-if="!auth.isAuthenticated.value"
                            to="/register"
                            class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20"
                        >
                            Join as an Author
                        </RouterLink>
                    </div>

                    <div class="mt-12 grid grid-cols-3 gap-6 border-t border-white/15 pt-8 sm:max-w-lg">
                        <div>
                            <div class="flex items-center gap-1.5 text-slate-400">
                                <BookOpen class="h-4 w-4 text-amber-300" />
                                <span class="text-xs font-medium uppercase tracking-wider">Catalog</span>
                            </div>
                            <p class="mt-1 text-2xl font-bold text-white">{{ stats.books_count }}+</p>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5 text-slate-400">
                                <Users class="h-4 w-4 text-amber-300" />
                                <span class="text-xs font-medium uppercase tracking-wider">Authors</span>
                            </div>
                            <p class="mt-1 text-2xl font-bold text-white">{{ stats.authors_count }}+</p>
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5 text-slate-400">
                                <Megaphone class="h-4 w-4 text-amber-300" />
                                <span class="text-xs font-medium uppercase tracking-wider">Promo Plans</span>
                            </div>
                            <p class="mt-1 text-2xl font-bold text-white">{{ stats.plans_count }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Books -->
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">Curated Shelf</p>
                    <h2 class="mt-1 font-serif text-3xl font-bold text-slate-900">Featured Books</h2>
                </div>
                <RouterLink
                    to="/books"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-700"
                >
                    Explore full catalog
                    <ArrowRight class="h-4 w-4" />
                </RouterLink>
            </div>

            <div v-if="loading" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div v-for="n in 4" :key="n" class="h-96 animate-pulse rounded-2xl bg-slate-200" />
            </div>

            <div v-else-if="featuredBooks.length" class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <BookCard v-for="book in featuredBooks" :key="book.id" :book="book" />
            </div>

            <div v-else class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
                No books available yet. Check back soon!
            </div>
        </section>

        <!-- Promotion Tiers Preview -->
        <section v-if="plans.length" class="border-y border-slate-200 bg-white py-16">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-widest text-indigo-600">For Authors</p>
                    <h2 class="mt-1 font-serif text-3xl font-bold text-slate-900">Simple, transparent promotion plans</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Pick a plan, select your book, choose a launch date, and reach eager readers.
                    </p>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="plan in plans"
                        :key="plan.id"
                        class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-stone-50/70 p-6"
                    >
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">{{ plan.badge || 'Plan' }}</span>
                                <span class="text-xl font-bold text-slate-900">{{ formatPrice(plan.price) }}</span>
                            </div>
                            <h3 class="mt-3 font-serif text-lg font-bold text-slate-900">{{ plan.name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ plan.description }}</p>
                        </div>

                        <RouterLink
                            :to="auth.isAuthor.value ? '/author/promotions' : '/register'"
                            class="mt-6 inline-flex w-full items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-semibold text-slate-800 transition hover:border-slate-900 hover:bg-slate-900 hover:text-white"
                        >
                            {{ auth.isAuthor.value ? 'Book this plan' : 'Get started' }}
                        </RouterLink>
                    </div>
                </div>
            </div>
        </section>

        <!-- Newsletter Subscribe -->
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-3xl bg-slate-900 px-6 py-12 text-white shadow-xl sm:px-12 lg:flex lg:items-center lg:justify-between lg:gap-12">
                <div class="max-w-xl">
                    <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-amber-300">
                        <Mail class="h-4 w-4" />
                        Weekly Reader Digest
                    </div>
                    <h2 class="mt-2 font-serif text-3xl font-bold">Never miss your next favorite book.</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-300">
                        Get hand-picked indie releases, limited-time promotions, and author spotlights delivered straight to your inbox.
                    </p>
                </div>

                <form class="mt-8 w-full max-w-md lg:mt-0" novalidate @submit.prevent="handleSubscribe">
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <input
                            v-model="newsletterEmail"
                            type="email"
                            placeholder="you@example.com"
                            class="w-full flex-1 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm text-white placeholder:text-slate-400 focus:border-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-300/40"
                        />
                        <button
                            type="submit"
                            :disabled="newsletterSubmitting"
                            class="shrink-0 rounded-xl bg-amber-400 px-6 py-3 text-sm font-bold text-slate-950 transition hover:bg-amber-300 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            {{ newsletterSubmitting ? 'Subscribing...' : 'Subscribe' }}
                        </button>
                    </div>
                    <p v-if="newsletterError" class="mt-2 text-xs font-medium text-rose-300">{{ newsletterError }}</p>
                    <p v-if="newsletterSuccess" class="mt-2 flex items-center gap-1.5 text-xs font-medium text-emerald-300">
                        <CheckCircle2 class="h-4 w-4" />
                        {{ newsletterSuccess }}
                    </p>
                </form>
            </div>
        </section>
    </div>
</template>
