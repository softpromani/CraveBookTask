<script setup>
import { computed, ref } from 'vue';
import { Eye, EyeOff, Check, X } from 'lucide-vue-next';

const props = defineProps({
    modelValue: {
        type: String,
        default: '',
    },
    label: {
        type: String,
        required: true,
    },
    placeholder: {
        type: String,
        default: '••••••••',
    },
    error: {
        type: String,
        default: '',
    },
    showStrength: {
        type: Boolean,
        default: false,
    },
    autocomplete: {
        type: String,
        default: 'current-password',
    },
});

const emit = defineEmits(['update:modelValue']);

const visible = ref(false);

const checks = computed(() => {
    const val = props.modelValue || '';
    return [
        { label: '8+ chars', passed: val.length >= 8 },
        { label: 'Upper & lower', passed: /[a-z]/.test(val) && /[A-Z]/.test(val) },
        { label: 'Number', passed: /\d/.test(val) },
        { label: 'Symbol', passed: /[^A-Za-z0-9]/.test(val) },
    ];
});

const score = computed(() => checks.value.filter((c) => c.passed).length);

const strengthMeta = computed(() => {
    if (!props.modelValue) {
        return { label: '', textColor: 'text-slate-400', barColor: 'bg-slate-200' };
    }
    switch (score.value) {
        case 0:
        case 1:
            return { label: 'Weak', textColor: 'text-rose-600', barColor: 'bg-rose-500' };
        case 2:
            return { label: 'Fair', textColor: 'text-amber-600', barColor: 'bg-amber-500' };
        case 3:
            return { label: 'Good', textColor: 'text-indigo-600', barColor: 'bg-indigo-500' };
        default:
            return { label: 'Strong', textColor: 'text-emerald-600', barColor: 'bg-emerald-500' };
    }
});
</script>

<template>
    <div>
        <div class="flex items-center justify-between">
            <label class="block text-sm font-semibold text-slate-800">{{ label }}</label>
            <span v-if="showStrength && modelValue" class="text-xs font-bold" :class="strengthMeta.textColor">
                {{ strengthMeta.label }}
            </span>
        </div>

        <div class="relative mt-1.5">
            <input
                :value="modelValue"
                :type="visible ? 'text' : 'password'"
                :placeholder="placeholder"
                :autocomplete="autocomplete"
                class="w-full rounded-xl border border-slate-300 py-2.5 pl-4 pr-11 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                @input="emit('update:modelValue', $event.target.value)"
            />
            <button
                type="button"
                :aria-label="visible ? 'Hide password' : 'Show password'"
                :title="visible ? 'Hide password' : 'Show password'"
                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 transition hover:text-slate-700 focus:outline-none"
                @click="visible = !visible"
            >
                <EyeOff v-if="visible" class="h-4 w-4" />
                <Eye v-else class="h-4 w-4" />
            </button>
        </div>

        <div v-if="showStrength && modelValue" class="mt-2.5 space-y-2">
            <div class="grid grid-cols-4 gap-1.5">
                <div
                    v-for="n in 4"
                    :key="n"
                    class="h-1.5 rounded-full transition-colors duration-200"
                    :class="n <= score ? strengthMeta.barColor : 'bg-slate-200'"
                />
            </div>
            <div class="flex flex-wrap gap-x-3 gap-y-1">
                <span
                    v-for="item in checks"
                    :key="item.label"
                    class="inline-flex items-center gap-1 text-[11px] font-medium"
                    :class="item.passed ? 'text-emerald-700' : 'text-slate-400'"
                >
                    <Check v-if="item.passed" class="h-3 w-3" />
                    <X v-else class="h-3 w-3" />
                    {{ item.label }}
                </span>
            </div>
        </div>

        <p v-if="error" class="mt-1 text-xs font-medium text-rose-600">{{ error }}</p>
    </div>
</template>
