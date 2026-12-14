<script setup>
import { BookOpen } from 'lucide-vue-next';
import { formatPrice } from '@/utils/formatters';

defineProps({
    book: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <RouterLink
        :to="`/books/${book.id}`"
        class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs transition duration-200 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md"
    >
        <div class="relative aspect-[5/7] w-full overflow-hidden bg-slate-100">
            <img
                v-if="book.cover_url"
                :src="book.cover_url"
                :alt="book.title"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
            />
            <div v-else class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-slate-800 to-indigo-900 p-6 text-center text-white">
                <BookOpen class="mb-3 h-10 w-10 text-indigo-300" />
                <span class="font-serif text-lg font-semibold leading-snug line-clamp-3">{{ book.title }}</span>
            </div>
            <span
                v-if="book.is_featured"
                class="absolute left-3 top-3 rounded-full bg-amber-400/95 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-slate-950 shadow-xs"
            >
                Featured
            </span>
        </div>

        <div class="flex flex-1 flex-col justify-between p-5">
            <div>
                <h3 class="font-serif text-lg font-semibold leading-snug text-slate-900 transition group-hover:text-indigo-600 line-clamp-2">
                    {{ book.title }}
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    by <span class="font-medium text-slate-700">{{ book.author?.name || 'Independent Author' }}</span>
                </p>
            </div>

            <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3">
                <span class="text-base font-bold text-slate-900">{{ formatPrice(book.price) }}</span>
                <span class="text-xs font-semibold text-indigo-600 group-hover:underline">View details &rarr;</span>
            </div>
        </div>
    </RouterLink>
</template>
