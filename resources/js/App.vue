<script setup>
import AppNavbar from '@/components/AppNavbar.vue';
import AppFooter from '@/components/AppFooter.vue';
import ToastContainer from '@/components/ToastContainer.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col">
        <AppNavbar />
        <ToastContainer />
        <main class="flex-1">
            <RouterView />
        </main>
        <AppFooter />
    </div>
</template>
