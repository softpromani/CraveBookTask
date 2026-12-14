import { reactive } from 'vue';

const STORAGE_KEY = 'cravebooks_checkout_draft';

function loadDraft() {
    try {
        const raw = sessionStorage.getItem(STORAGE_KEY);
        return raw ? JSON.parse(raw) : null;
    } catch {
        return null;
    }
}

const initial = loadDraft();

const draft = reactive({
    plan: initial?.plan || null,
    book: initial?.book || null,
    promotion_date: initial?.promotion_date || '',
});

function save() {
    sessionStorage.setItem(STORAGE_KEY, JSON.stringify(draft));
}

export function useCheckoutStore() {
    function setSelection({ plan, book, promotion_date }) {
        draft.plan = plan;
        draft.book = book;
        draft.promotion_date = promotion_date;
        save();
    }

    function clear() {
        draft.plan = null;
        draft.book = null;
        draft.promotion_date = '';
        sessionStorage.removeItem(STORAGE_KEY);
    }

    return {
        draft,
        setSelection,
        clear,
    };
}
