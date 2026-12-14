<script setup>
import { onMounted, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { CreditCard, ShieldCheck, CheckCircle2, ArrowLeft, Sparkles } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import { AUTHOR_NAV_LINKS } from '@/constants/authorLinks';
import api, { extractErrorMessage } from '@/services/api';
import { useCheckoutStore } from '@/stores/checkout';
import { useToastStore } from '@/stores/toast';
import { formatDate, formatPrice } from '@/utils/formatters';

const route = useRoute();
const router = useRouter();
const checkout = useCheckoutStore();
const toast = useToastStore();

const paymentMethod = ref('demo');
const stripeEnabled = ref(false);
const processing = ref(false);
const verifyingStripe = ref(false);
const errorMessage = ref('');

onMounted(async () => {
    try {
        const { data } = await api.get('/author/checkout/config');
        stripeEnabled.value = Boolean(data.stripe_enabled);
    } catch {
        stripeEnabled.value = false;
    }

    // Handle return from Stripe Checkout test mode
    const stripeStatus = route.query.stripe_status;
    const orderId = route.query.order_id;
    const sessionId = route.query.session_id;

    if (stripeStatus === 'success' && orderId && sessionId) {
        verifyingStripe.value = true;
        try {
            await api.post('/author/checkout/stripe/verify', {
                order_id: Number(orderId),
                session_id: String(sessionId),
            });
            checkout.clear();
            toast.success('Stripe test-mode payment verified and promotion booked!');
            router.replace('/author/my-promotions');
        } catch (error) {
            errorMessage.value = extractErrorMessage(error, 'Failed to verify Stripe payment.');
            toast.error(errorMessage.value);
        } finally {
            verifyingStripe.value = false;
        }
    } else if (stripeStatus === 'cancelled') {
        errorMessage.value = 'Stripe checkout was cancelled. You can confirm again or switch to Demo Payment.';
    }
});

async function handleConfirm() {
    if (!checkout.draft.plan || !checkout.draft.book || !checkout.draft.promotion_date) {
        errorMessage.value = 'Please choose a promotion plan, book, and date first.';
        return;
    }

    processing.value = true;
    errorMessage.value = '';

    try {
        const origin = window.location.origin;
        const { data } = await api.post('/author/checkout', {
            promotion_plan_id: checkout.draft.plan.id,
            book_id: checkout.draft.book.id,
            promotion_date: checkout.draft.promotion_date,
            payment_method: paymentMethod.value,
            success_url: `${origin}/author/checkout?stripe_status=success&order_id=${'{ORDER_ID}'}&session_id={CHECKOUT_SESSION_ID}`,
            cancel_url: `${origin}/author/checkout?stripe_status=cancelled`,
        });

        if (data.requires_redirect && data.checkout_url) {
            window.location.href = data.checkout_url;
            return;
        }

        checkout.clear();
        toast.success('Promotion booked and confirmed!');
        router.push('/author/my-promotions');
    } catch (error) {
        errorMessage.value = extractErrorMessage(error, 'Checkout failed. Please verify your selection.');
        toast.error(errorMessage.value);
    } finally {
        processing.value = false;
    }
}
</script>

<template>
    <DashboardShell
        title="Checkout"
        subtitle="Review your promotion summary and confirm payment."
        :links="AUTHOR_NAV_LINKS"
    >
        <div v-if="verifyingStripe" class="rounded-3xl border border-indigo-200 bg-white p-12 text-center">
            <Sparkles class="mx-auto h-10 w-10 animate-spin text-indigo-600" />
            <h2 class="mt-4 font-serif text-2xl font-bold text-slate-900">Verifying Stripe Test Payment...</h2>
            <p class="mt-1 text-sm text-slate-600">Hold tight while we confirm your booking.</p>
        </div>

        <div v-else-if="!checkout.draft.plan || !checkout.draft.book" class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center">
            <CreditCard class="mx-auto h-10 w-10 text-slate-400" />
            <h2 class="mt-3 font-serif text-2xl font-bold text-slate-900">Your checkout summary is empty</h2>
            <p class="mt-1 text-sm text-slate-600">Select a promotion plan, book, and promotion date first.</p>
            <RouterLink
                to="/author/promotions"
                class="mt-6 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white"
            >
                <ArrowLeft class="h-4 w-4" />
                Choose a Promotion Plan
            </RouterLink>
        </div>

        <div v-else class="grid gap-8 lg:grid-cols-12">
            <!-- Summary -->
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-7">
                <h2 class="font-serif text-2xl font-bold text-slate-900">Order Summary</h2>

                <div class="mt-6 flex items-center gap-4 rounded-2xl border border-slate-200 bg-stone-50 p-4">
                    <div class="h-24 w-16 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
                        <img
                            v-if="checkout.draft.book.cover_url"
                            :src="checkout.draft.book.cover_url"
                            :alt="checkout.draft.book.title"
                            class="h-full w-full object-cover"
                        />
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-indigo-600">Selected Book</p>
                        <h3 class="font-serif text-lg font-bold text-slate-900">{{ checkout.draft.book.title }}</h3>
                        <p class="text-xs text-slate-500">List Price: {{ formatPrice(checkout.draft.book.price) }}</p>
                    </div>
                </div>

                <dl class="mt-6 divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between py-3.5">
                        <dt class="text-slate-500">Promotion Plan</dt>
                        <dd class="font-semibold text-slate-900">{{ checkout.draft.plan.name }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-3.5">
                        <dt class="text-slate-500">Scheduled Date</dt>
                        <dd class="font-semibold text-slate-900">{{ formatDate(checkout.draft.promotion_date) }}</dd>
                    </div>
                    <div class="flex items-center justify-between py-4 text-base">
                        <dt class="font-bold text-slate-900">Total Amount</dt>
                        <dd class="text-2xl font-bold text-indigo-600">{{ formatPrice(checkout.draft.plan.price) }}</dd>
                    </div>
                </dl>

                <RouterLink to="/author/promotions" class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-slate-900">
                    <ArrowLeft class="h-3.5 w-3.5" />
                    Change plan, book, or date
                </RouterLink>
            </div>

            <!-- Payment Method -->
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8 lg:col-span-5">
                <h2 class="font-serif text-2xl font-bold text-slate-900">Payment Method</h2>
                <p class="mt-1 text-xs text-slate-500">Choose instant Demo Payment or Stripe Test Mode.</p>

                <div class="mt-5 space-y-3">
                    <label
                        class="flex cursor-pointer items-start gap-3 rounded-2xl border-2 p-4 transition"
                        :class="paymentMethod === 'demo' ? 'border-indigo-600 bg-indigo-50/40' : 'border-slate-200'"
                    >
                        <input v-model="paymentMethod" type="radio" value="demo" class="mt-1" />
                        <div>
                            <p class="text-sm font-bold text-slate-900">Demo Card Checkout</p>
                            <p class="text-xs text-slate-500">Instant dummy payment confirmation for testing without Stripe keys.</p>
                        </div>
                    </label>

                    <label
                        class="flex items-start gap-3 rounded-2xl border-2 p-4 transition"
                        :class="[
                            paymentMethod === 'stripe' ? 'border-indigo-600 bg-indigo-50/40' : 'border-slate-200',
                            !stripeEnabled ? 'cursor-not-allowed opacity-60' : 'cursor-pointer',
                        ]"
                    >
                        <input v-model="paymentMethod" type="radio" value="stripe" :disabled="!stripeEnabled" class="mt-1" />
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-bold text-slate-900">Stripe Test Mode</p>
                                <span
                                    class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase"
                                    :class="stripeEnabled ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                >
                                    {{ stripeEnabled ? 'Ready' : 'Keys Not Set' }}
                                </span>
                            </div>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{
                                    stripeEnabled
                                        ? 'Redirects to Stripe Checkout test session and verifies payment automatically.'
                                        : 'Set STRIPE_KEY and STRIPE_SECRET in .env to enable Stripe Checkout.'
                                }}
                            </p>
                        </div>
                    </label>
                </div>

                <p v-if="errorMessage" class="mt-4 rounded-xl bg-rose-50 p-3 text-xs font-medium text-rose-700">
                    {{ errorMessage }}
                </p>

                <button
                    type="button"
                    :disabled="processing"
                    class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-indigo-600 disabled:opacity-60"
                    @click="handleConfirm"
                >
                    <CheckCircle2 class="h-4 w-4" />
                    {{ processing ? 'Processing...' : `Confirm & Pay ${formatPrice(checkout.draft.plan.price)}` }}
                </button>

                <div class="mt-4 flex items-center justify-center gap-1.5 text-xs text-slate-400">
                    <ShieldCheck class="h-4 w-4 text-emerald-600" />
                    Secure server-side order verification
                </div>
            </div>
        </div>
    </DashboardShell>
</template>
