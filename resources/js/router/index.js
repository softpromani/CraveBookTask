import { createRouter, createWebHistory } from 'vue-router';
import { useAuthStore } from '@/stores/auth';

import HomeView from '@/views/public/HomeView.vue';
import BooksView from '@/views/public/BooksView.vue';
import BookDetailView from '@/views/public/BookDetailView.vue';
import ContactView from '@/views/public/ContactView.vue';
import LoginView from '@/views/auth/LoginView.vue';
import RegisterView from '@/views/auth/RegisterView.vue';
import ProfileView from '@/views/ProfileView.vue';

import AuthorBooksView from '@/views/author/AuthorBooksView.vue';
import AuthorPromotionsView from '@/views/author/AuthorPromotionsView.vue';
import AuthorCheckoutView from '@/views/author/AuthorCheckoutView.vue';
import AuthorMyPromotionsView from '@/views/author/AuthorMyPromotionsView.vue';

import AdminAuthorsView from '@/views/admin/AdminAuthorsView.vue';
import AdminOrdersView from '@/views/admin/AdminOrdersView.vue';
import AdminInquiriesView from '@/views/admin/AdminInquiriesView.vue';
import AdminSubscribersView from '@/views/admin/AdminSubscribersView.vue';

const routes = [
    { path: '/', name: 'home', component: HomeView },
    { path: '/books', name: 'books', component: BooksView },
    { path: '/books/:id', name: 'book-detail', component: BookDetailView },
    { path: '/contact', name: 'contact', component: ContactView },

    { path: '/login', name: 'login', component: LoginView, meta: { guestOnly: true } },
    { path: '/register', name: 'register', component: RegisterView, meta: { guestOnly: true } },
    { path: '/profile', name: 'profile', component: ProfileView, meta: { requiresAuth: true } },

    // Author routes
    { path: '/author', redirect: '/author/books', meta: { requiresAuth: true, role: 'author' } },
    { path: '/author/books', name: 'author-books', component: AuthorBooksView, meta: { requiresAuth: true, role: 'author' } },
    { path: '/author/promotions', name: 'author-promotions', component: AuthorPromotionsView, meta: { requiresAuth: true, role: 'author' } },
    { path: '/author/checkout', name: 'author-checkout', component: AuthorCheckoutView, meta: { requiresAuth: true, role: 'author' } },
    { path: '/author/my-promotions', name: 'author-my-promotions', component: AuthorMyPromotionsView, meta: { requiresAuth: true, role: 'author' } },

    // Admin routes
    { path: '/admin', redirect: '/admin/authors', meta: { requiresAuth: true, role: 'admin' } },
    { path: '/admin/authors', name: 'admin-authors', component: AdminAuthorsView, meta: { requiresAuth: true, role: 'admin' } },
    { path: '/admin/orders', name: 'admin-orders', component: AdminOrdersView, meta: { requiresAuth: true, role: 'admin' } },
    { path: '/admin/inquiries', name: 'admin-inquiries', component: AdminInquiriesView, meta: { requiresAuth: true, role: 'admin' } },
    { path: '/admin/subscribers', name: 'admin-subscribers', component: AdminSubscribersView, meta: { requiresAuth: true, role: 'admin' } },

    { path: '/:pathMatch(.*)*', redirect: '/' },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});

router.beforeEach(async (to) => {
    const auth = useAuthStore();
    await auth.initialize();

    const isAuthenticated = auth.isAuthenticated.value;
    const role = auth.user.value?.role;

    if (to.meta.guestOnly && isAuthenticated) {
        return role === 'admin' ? '/admin/authors' : '/author/books';
    }

    if (to.meta.requiresAuth && !isAuthenticated) {
        return { path: '/login', query: { redirect: to.fullPath } };
    }

    if (to.meta.role && role !== to.meta.role) {
        return role === 'admin' ? '/admin/authors' : '/author/books';
    }

    return true;
});

export default router;
