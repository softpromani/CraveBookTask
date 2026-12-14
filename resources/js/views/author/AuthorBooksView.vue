<script setup>
import { onMounted, reactive, ref } from 'vue';
import { Plus, Pencil, Trash2, Upload, BookOpen, ExternalLink, X } from 'lucide-vue-next';
import DashboardShell from '@/components/DashboardShell.vue';
import { AUTHOR_NAV_LINKS } from '@/constants/authorLinks';
import api, { extractErrorMessage, extractFieldErrors } from '@/services/api';
import { useToastStore } from '@/stores/toast';
import { formatPrice } from '@/utils/formatters';

const toast = useToastStore();

const books = ref([]);
const loading = ref(true);
const showModal = ref(false);
const editingBook = ref(null);
const saving = ref(false);
const errors = ref({});

const form = reactive({
    title: '',
    description: '',
    price: '',
    cover_file: null,
    cover_preview: '',
    remove_cover: false,
});

async function fetchBooks() {
    loading.value = true;
    try {
        const { data } = await api.get('/author/books');
        books.value = data.data || [];
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Failed to load your books.'));
    } finally {
        loading.value = false;
    }
}

onMounted(fetchBooks);

function openCreateModal() {
    editingBook.value = null;
    form.title = '';
    form.description = '';
    form.price = '';
    form.cover_file = null;
    form.cover_preview = '';
    form.remove_cover = false;
    errors.value = {};
    showModal.value = true;
}

function openEditModal(book) {
    editingBook.value = book;
    form.title = book.title;
    form.description = book.description;
    form.price = String(book.price);
    form.cover_file = null;
    form.cover_preview = book.cover_url || '';
    form.remove_cover = false;
    errors.value = {};
    showModal.value = true;
}

function onFileChange(event) {
    const file = event.target.files?.[0];
    if (!file) return;
    form.cover_file = file;
    form.remove_cover = false;
    form.cover_preview = URL.createObjectURL(file);
}

function validateClient() {
    const next = {};
    if (form.title.trim().length < 2) {
        next.title = ['Title must be at least 2 characters.'];
    }
    if (form.description.trim().length < 10) {
        next.description = ['Description must be at least 10 characters.'];
    }
    const priceNum = Number(form.price);
    if (Number.isNaN(priceNum) || priceNum < 0.99 || priceNum > 999.99) {
        next.price = ['Price must be between $0.99 and $999.99.'];
    }
    errors.value = next;
    return Object.keys(next).length === 0;
}

async function handleSave() {
    if (!validateClient()) return;

    saving.value = true;
    errors.value = {};

    const payload = new FormData();
    payload.append('title', form.title.trim());
    payload.append('description', form.description.trim());
    payload.append('price', String(Number(form.price).toFixed(2)));
    if (form.cover_file) {
        payload.append('cover_image', form.cover_file);
    }
    if (form.remove_cover) {
        payload.append('remove_cover', '1');
    }

    try {
        if (editingBook.value) {
            payload.append('_method', 'PUT');
            await api.post(`/author/books/${editingBook.value.id}`, payload, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            toast.success('Book updated successfully.');
        } else {
            await api.post('/author/books', payload, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            toast.success('Book created successfully.');
        }
        showModal.value = false;
        await fetchBooks();
    } catch (error) {
        errors.value = extractFieldErrors(error);
        toast.error(extractErrorMessage(error, 'Could not save book.'));
    } finally {
        saving.value = false;
    }
}

async function handleDelete(book) {
    if (!window.confirm(`Delete "${book.title}"? This will also remove any promotions tied to it.`)) {
        return;
    }

    try {
        await api.delete(`/author/books/${book.id}`);
        books.value = books.value.filter((b) => b.id !== book.id);
        toast.success('Book deleted.');
    } catch (error) {
        toast.error(extractErrorMessage(error, 'Could not delete book.'));
    }
}
</script>

<template>
    <DashboardShell
        title="Author Dashboard"
        subtitle="Manage your published books, covers, and pricing."
        :links="AUTHOR_NAV_LINKS"
    >
        <div class="mb-6 flex items-center justify-between">
            <p class="text-sm text-slate-600">
                You have <strong class="text-slate-900">{{ books.length }}</strong> book{{ books.length === 1 ? '' : 's' }} in your catalog.
            </p>
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700"
                @click="openCreateModal"
            >
                <Plus class="h-4 w-4" />
                Add New Book
            </button>
        </div>

        <div v-if="loading" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div v-for="n in 3" :key="n" class="h-52 animate-pulse rounded-2xl bg-slate-200" />
        </div>

        <div v-else-if="books.length" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="book in books"
                :key="book.id"
                class="flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-xs"
            >
                <div class="flex gap-4">
                    <div class="h-28 w-20 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                        <img v-if="book.cover_url" :src="book.cover_url" :alt="book.title" class="h-full w-full object-cover" />
                        <div v-else class="flex h-full w-full items-center justify-center bg-slate-800 text-indigo-300">
                            <BookOpen class="h-6 w-6" />
                        </div>
                    </div>

                    <div class="min-w-0 flex-1">
                        <h2 class="font-serif text-lg font-bold text-slate-900 line-clamp-2">{{ book.title }}</h2>
                        <p class="mt-1 text-sm font-bold text-indigo-600">{{ formatPrice(book.price) }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500 line-clamp-3">{{ book.description }}</p>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                    <RouterLink
                        :to="`/books/${book.id}`"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 hover:text-indigo-600"
                    >
                        Public Page
                        <ExternalLink class="h-3.5 w-3.5" />
                    </RouterLink>

                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                            @click="openEditModal(book)"
                        >
                            <Pencil class="h-3.5 w-3.5" />
                            Edit
                        </button>
                        <button
                            type="button"
                            class="inline-flex items-center gap-1 rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50"
                            @click="handleDelete(book)"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-else class="rounded-3xl border border-dashed border-slate-300 bg-white p-14 text-center">
            <BookOpen class="mx-auto h-10 w-10 text-slate-400" />
            <h2 class="mt-3 font-serif text-xl font-bold text-slate-900">No books published yet</h2>
            <p class="mt-1 text-sm text-slate-500">Create your first book to list it in the public catalog and book promotions.</p>
            <button
                type="button"
                class="mt-5 inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white"
                @click="openCreateModal"
            >
                <Plus class="h-4 w-4" />
                Add Your First Book
            </button>
        </div>

        <!-- Create/Edit Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-xs">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-3xl bg-white p-6 shadow-2xl sm:p-8">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <h2 class="font-serif text-2xl font-bold text-slate-900">
                        {{ editingBook ? 'Edit Book' : 'Add New Book' }}
                    </h2>
                    <button type="button" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100" @click="showModal = false">
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <form class="mt-5 space-y-4" novalidate @submit.prevent="handleSave">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800">Book Title</label>
                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="e.g. The Glass Cartographer"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                        />
                        <p v-if="errors.title" class="mt-1 text-xs font-medium text-rose-600">{{ errors.title[0] }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">Price (USD)</label>
                        <input
                            v-model="form.price"
                            type="number"
                            step="0.01"
                            min="0.99"
                            placeholder="14.99"
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                        />
                        <p v-if="errors.price" class="mt-1 text-xs font-medium text-rose-600">{{ errors.price[0] }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">Description</label>
                        <textarea
                            v-model="form.description"
                            rows="4"
                            placeholder="Write an engaging blurb for readers..."
                            class="mt-1.5 w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none"
                        />
                        <p v-if="errors.description" class="mt-1 text-xs font-medium text-rose-600">{{ errors.description[0] }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-800">Cover Image (JPG, PNG, WEBP up to 2MB)</label>
                        <div class="mt-2 flex items-center gap-4">
                            <div class="h-24 w-16 shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-100">
                                <img v-if="form.cover_preview" :src="form.cover_preview" alt="Cover preview" class="h-full w-full object-cover" />
                                <div v-else class="flex h-full w-full items-center justify-center text-slate-400">
                                    <BookOpen class="h-5 w-5" />
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                    <Upload class="h-3.5 w-3.5" />
                                    Choose Cover File
                                    <input type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onFileChange" />
                                </label>
                                <button
                                    v-if="form.cover_preview"
                                    type="button"
                                    class="text-left text-xs font-medium text-rose-600 hover:underline"
                                    @click="form.cover_file = null; form.cover_preview = ''; form.remove_cover = true"
                                >
                                    Remove cover
                                </button>
                            </div>
                        </div>
                        <p v-if="errors.cover_image" class="mt-1 text-xs font-medium text-rose-600">{{ errors.cover_image[0] }}</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-4">
                        <button
                            type="button"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                            @click="showModal = false"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="saving"
                            class="rounded-xl bg-slate-900 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-600 disabled:opacity-60"
                        >
                            {{ saving ? 'Saving...' : (editingBook ? 'Save Changes' : 'Create Book') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </DashboardShell>
</template>
