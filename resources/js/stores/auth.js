import { computed, reactive } from 'vue';
import api from '@/services/api';

const storedUser = localStorage.getItem('cravebooks_user');

const state = reactive({
    user: storedUser ? JSON.parse(storedUser) : null,
    token: localStorage.getItem('cravebooks_token') || null,
    initialized: false,
});

function persistAuth(user, token) {
    state.user = user;
    state.token = token;
    if (user && token) {
        localStorage.setItem('cravebooks_user', JSON.stringify(user));
        localStorage.setItem('cravebooks_token', token);
    } else {
        localStorage.removeItem('cravebooks_user');
        localStorage.removeItem('cravebooks_token');
    }
}

export function useAuthStore() {
    const isAuthenticated = computed(() => Boolean(state.token && state.user));
    const isAdmin = computed(() => state.user?.role === 'admin');
    const isAuthor = computed(() => state.user?.role === 'author');

    async function initialize() {
        if (state.initialized) return;
        state.initialized = true;

        if (!state.token) {
            return;
        }

        try {
            const { data } = await api.get('/auth/me');
            persistAuth(data.data ?? data, state.token);
        } catch {
            persistAuth(null, null);
        }
    }

    async function login(credentials) {
        const { data } = await api.post('/auth/login', credentials);
        persistAuth(data.user, data.token);
        return data.user;
    }

    async function register(payload) {
        const { data } = await api.post('/auth/register', payload);
        persistAuth(data.user, data.token);
        return data.user;
    }

    async function logout() {
        try {
            if (state.token) {
                await api.post('/auth/logout');
            }
        } finally {
            persistAuth(null, null);
        }
    }

    function setUser(user) {
        persistAuth(user, state.token);
    }

    return {
        state,
        user: computed(() => state.user),
        isAuthenticated,
        isAdmin,
        isAuthor,
        initialize,
        login,
        register,
        logout,
        setUser,
    };
}
