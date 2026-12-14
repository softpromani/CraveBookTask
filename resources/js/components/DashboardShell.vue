<script setup>
defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    links: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col justify-between gap-4 border-b border-slate-200 pb-6 md:flex-row md:items-end">
            <div>
                <h1 class="font-serif text-3xl font-bold tracking-tight text-slate-900">{{ title }}</h1>
                <p v-if="subtitle" class="mt-1 text-sm text-slate-600">{{ subtitle }}</p>
            </div>

            <nav class="flex flex-wrap gap-2">
                <RouterLink
                    v-for="link in links"
                    :key="link.to"
                    :to="link.to"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
                    active-class="!border-slate-900 !bg-slate-900 !text-white shadow-xs"
                >
                    <component :is="link.icon" v-if="link.icon" class="h-4 w-4" />
                    {{ link.label }}
                </RouterLink>
            </nav>
        </div>

        <slot />
    </div>
</template>
