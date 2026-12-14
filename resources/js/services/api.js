import axios from 'axios';

const api = axios.create({
    baseURL: '/api',
    headers: {
        Accept: 'application/json',
    },
});

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('cravebooks_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

api.interceptors.response.use(
    (response) => response,
    (error) => {
        if (error.response?.status === 401) {
            localStorage.removeItem('cravebooks_token');
            localStorage.removeItem('cravebooks_user');
        }
        return Promise.reject(error);
    }
);

export function extractErrorMessage(error, fallback = 'Something went wrong. Please try again.') {
    const data = error?.response?.data;
    if (data?.errors) {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey][0]) {
            return data.errors[firstKey][0];
        }
    }
    return data?.message || fallback;
}

export function extractFieldErrors(error) {
    return error?.response?.data?.errors || {};
}

export default api;
