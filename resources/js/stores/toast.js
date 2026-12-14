import { reactive } from 'vue';

const toasts = reactive([]);
let nextId = 1;

export function useToastStore() {
    function push(message, type = 'success', duration = 4200) {
        const id = nextId++;
        toasts.push({ id, message, type });
        setTimeout(() => dismiss(id), duration);
    }

    function dismiss(id) {
        const index = toasts.findIndex((item) => item.id === id);
        if (index !== -1) {
            toasts.splice(index, 1);
        }
    }

    return {
        toasts,
        success: (message) => push(message, 'success'),
        error: (message) => push(message, 'error', 5500),
        dismiss,
    };
}
