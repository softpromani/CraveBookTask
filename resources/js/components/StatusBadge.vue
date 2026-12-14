<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
    },
    label: {
        type: String,
        default: '',
    },
});

const badgeClasses = computed(() => {
    switch (props.status) {
        case 'confirmed':
        case 'replied':
        case 'completed':
            return 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20';
        case 'scheduled':
            return 'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-600/20';
        case 'pending':
            return 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20';
        case 'cancelled':
            return 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20';
        default:
            return 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-500/20';
    }
});

const displayLabel = computed(() => props.label || props.status.charAt(0).toUpperCase() + props.status.slice(1));
</script>

<template>
    <span :class="badgeClasses" class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold">
        {{ displayLabel }}
    </span>
</template>
