<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { Check, ArrowRight, Calendar, BookOpen, AlertCircle } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import { AUTHOR_NAV_LINKS } from '@/constants/authorLinks';
import api, { extractErrorMessage } from '@/services/api';
import { useCheckoutStore } from '@/stores/checkout';
import { useToastStore } from '@/stores/toast';
import { formatPrice } from '@/utils/formatters';

const router = useRouter();
const checkout = useCheckoutStore();
const toast = useToastStore();

const plans = ref([]);
const books = ref([]);
const loading = ref(true);

const selectedPlanId = ref(checkout.draft.plan?.id || null);
const selectedBookId = ref(checkout.draft.book?.id || null);
const promotionDate = ref(checkout.draft.promotion_date || '');
const validationError = ref('');

const todayDate = computed(() => {
    const now = new Date();
    return now.toISOString().split('T')[0];
});

const selectedPlan = computed(() => plans.value.find((p) => p.id === selectedPlanId.value) || null);
const selectedBook = computed(() => books.value.find((b) => b.id === selectedBookId.value) || null);

onMounted(async () => {
    try {
        const [plansRes, booksRes] = await Promise.all([
            api.get('/author/promotion-plans'),
            api.get('/author/books'),
        ]);
        plans.value = plansRes.data.data || [];
        books.value = booksRes.data.data || [];

        if (!selectedPlanId.value && plans.value.length) {
            selectedPlanId.value = plans.value[0].id;
        }
        if (!selectedBookId.value && books.value.length) {
            selectedBookId.value = books.value[0].id;
        }
        if (!promotionDate.value) {
            const nextWeek = new Date();
            nextWeek.setDate(nextWeek.getDate() + 3);
            promotionDate.value = nextWeek.toISOString().split('T')[0];
        }
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load promotion plans.'));
    } finally {
        loading.value = false;
    }
});

function proceedToCheckout() {
    validationError.value = '';

    if (!selectedPlan.value) {
        validationError.value = 'Please select one of the 4 promotion plans.';
        return;
    }
    if (!selectedBook.value) {
        validationError.value = 'Please select one of your books to promote.';
        return;
    }
    if (!promotionDate.value || promotionDate.value < todayDate.value) {
        validationError.value = 'Please pick today or a future date for your promotion.';
        return;
    }

    checkout.setSelection({
        plan: selectedPlan.value,
        book: selectedBook.value,
        promotion_date: promotionDate.value,
    });

    router.push('/author/checkout');
}
</script>

<template>
    <DashboardShell
        title="Book a Promotion"
        subtitle="Choose one of our 4 fixed promotion plans, pick your book, and select a campaign date."
        :links="AUTHOR_NAV_LINKS"
    >
        <div v-if="loading" class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            <div v-for="n in 4" :key="n" class="h-72 animate-pulse rounded-2xl bg-slate-200" />
        </div>

        <template v-else>
            <!-- 4 Fixed Plans -->
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                <button
                    v-for="plan in plans"
                    :key="plan.id"
                    type="button"
                    class="flex flex-col justify-between rounded-2xl border-2 p-6 text-left transition"
                    :class="
                        selectedPlanId === plan.id
                            ? 'border-indigo-600 bg-indigo-50/40 shadow-md'
                            : 'border-slate-200 bg-white hover:border-slate-300'
                    "
                    @click="selectedPlanId = plan.id"
                >
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider"
                                :class="selectedPlanId === plan.id ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700'"
                            >
                                {{ plan.badge || 'Plan' }}
                            </span>
                            <span class="text-2xl font-bold text-slate-900">{{ formatPrice(plan.price) }}</span>
                        </div>
                        <h2 class="mt-4 font-serif text-lg font-bold text-slate-900">{{ plan.name }}</h2>
                        <p class="mt-2 text-xs leading-relaxed text-slate-600">{{ plan.description }}</p>

                        <ul class="mt-4 space-y-2 border-t border-slate-100 pt-4">
                            <li v-for="(feat, idx) in plan.features" :key="idx" class="flex items-start gap-2 text-xs text-slate-700">
                                <Check class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-600" />
                                <span>{{ feat }}</span>
                            </li>
                        </ul>
                    </div>

                    <div
                        class="mt-6 rounded-xl py-2 text-center text-xs font-bold"
                        :class="selectedPlanId === plan.id ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-700'"
                    >
                        {{ selectedPlanId === plan.id ? 'Selected Plan' : 'Select Plan' }}
                    </div>
                </button>
            </div>

            <!-- Book & Date Picker -->
            <div class="mt-10 rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
                <h2 class="font-serif text-2xl font-bold text-slate-900">Campaign Details</h2>
                <p class="mt-1 text-sm text-slate-600">Select which book to promote and when the campaign should run.</p>

                <div v-if="!books.length" class="mt-6 flex items-center justify-between gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <div class="flex items-start gap-3">
                        <AlertCircle class="mt-0.5 h-5 w-5 text-amber-700" />
                        <div>
                            <p class="text-sm font-bold text-amber-950">You haven't added any books yet</p>
                            <p class="text-xs text-amber-800">Add a book first before booking a promotion campaign.</p>
                        </div>
                    </div>
                    <RouterLink to="/author/books" class="shrink-0 rounded-xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">
                        Add a Book
                    </RouterLink>
                </div>

                <div v-else class="mt-6 grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                            <BookOpen class="h-4 w-4 text-indigo-600" />
                            Choose Your Book
                        </label>
                        <select
                            v-model="selectedBookId"
                            class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none"
                        >
                            <option v-for="book in books" :key="book.id" :value="book.id">
                                {{ book.title }} ({{ formatPrice(book.price) }})
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                            <Calendar class="h-4 w-4 text-indigo-600" />
                            Promotion Date
                        </label>
                        <input
                            v-model="promotionDate"
                            type="date"
                            :min="todayDate"
                            class="mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none"
                        />
                    </div>
                </div>

                <p v-if="validationError" class="mt-4 text-sm font-medium text-rose-600">{{ validationError }}</p>

                <div v-if="books.length" class="mt-8 flex flex-col items-start justify-between gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Selected Total</p>
                        <p class="text-2xl font-bold text-slate-900">
                            {{ selectedPlan ? formatPrice(selectedPlan.price) : '$0.00' }}
                            <span class="text-sm font-normal text-slate-500">&middot; {{ selectedPlan?.name }}</span>
                        </p>
                    </div>
                    <button
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-600"
                        @click="proceedToCheckout"
                    >
                        Continue to Checkout
                        <ArrowRight class="h-4 w-4" />
                    </button>
                </div>
            </div>
        </template>
    </DashboardShell>
</template>
