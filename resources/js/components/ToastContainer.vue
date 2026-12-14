<script setup>
import { CheckCircle2, AlertCircle, X } from 'lucide-vue-next';
import { useToastStore } from '@/stores/toast';

const { toasts, dismiss } = useToastStore();
</script>

<template>
    <div class="pointer-events-none fixed right-4 top-20 z-50 flex w-full max-w-sm flex-col gap-2.5 px-4 sm:px-0">
        <TransitionGroup
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-2 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-for="toast in toasts"
                :key="toast.id"
                class="pointer-events-auto flex items-start gap-3 rounded-xl border bg-white p-4 shadow-lg"
                :class="toast.type === 'error' ? 'border-rose-200' : 'border-emerald-200'"
            >
                <AlertCircle v-if="toast.type === 'error'" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                <CheckCircle2 v-else class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                <p class="flex-1 text-sm font-medium text-slate-800">{{ toast.message }}</p>
                <button
                    type="button"
                    class="rounded-md p-1 text-slate-400 hover:bg-slate-100 hover:text-slate-600"
                    @click="dismiss(toast.id)"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
        </TransitionGroup>
    </div>
</template>
