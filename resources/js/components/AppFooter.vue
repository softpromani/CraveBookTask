<script setup>
import { BookMarked } from 'lucide-vue-next';
</script>

<template>
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2">
                <BookMarked class="h-4 w-4 text-slate-800" />
                <span class="font-serif font-semibold text-slate-800">CraveBooks</span>
                <span>&middot; Book Promotion Platform</span>
            </div>
            <div class="flex items-center gap-6">
                <RouterLink to="/" class="hover:text-slate-900">Home</RouterLink>
                <RouterLink to="/books" class="hover:text-slate-900">Books</RouterLink>
                <RouterLink to="/contact" class="hover:text-slate-900">Contact Us</RouterLink>
                <RouterLink to="/login" class="hover:text-slate-900">Portal</RouterLink>
            </div>
        </div>
    </footer>
</template>
