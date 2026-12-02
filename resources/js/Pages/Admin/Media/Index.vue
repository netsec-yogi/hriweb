<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { fileSize } from '@/format';
import type { MediaCategory, MediaItem, SharedProps } from '@/types';

const props = defineProps<{
    media: { data: MediaItem[]; links: { url: string | null; label: string; active: boolean }[]; total: number };
    filters: Record<string, string | undefined>; categories: MediaCategory[]; tags: string[];
    stats: { total: number; bytes: number; needsAlt: number; unused: number }; limits: { maxKb: number }; can: { delete: boolean };
}>();
const base = `${usePage<SharedProps>().props.admin!.prefix}/media`;

// Filters
const f = ref({ q: '', category: '', tag: '', usage: '', alt: '', visibility: '', sort: 'newest', ...props.filters });
let t: number | undefined;
watch(f, () => {
    clearTimeout(t);
    t = window.setTimeout(() => router.get(base, Object.fromEntries(Object.entries(f.value).filter(([, v]) => v)), { preserveState: true, preserveScroll: true, replace: true }), 300);
}, { deep: true });

// Bulk upload (alt text can be added afterwards; images without it are flagged and cannot be placed on pages)
const up = useForm<{ files: File[]; category_id: string; tags: string; is_private: boolean }>({ files: [], category_id: '', tags: '', is_private: false });
const dragging = ref(false);
const addFiles = (l: FileList | null) => (up.files = [...up.files, ...Array.from(l ?? [])].slice(0, 50));
const upload = () => up.post(base, { forceFormData: true, preserveScroll: true, onSuccess: () => up.reset('files') });
const uploadErrors = computed(() => Object.entries(up.errors).map(([, v]) => v));

// Selection & bulk actions
const selected = ref<Set<number>>(new Set());
const toggle = (id: number) => { const s = new Set(selected.value); s.has(id) ? s.delete(id) : s.add(id); selected.value = s; };
const allOnPage = computed(() => props.media.data.length > 0 && props.media.data.every((m) => selected.value.has(m.id)));
const toggleAll = () => (selected.value = allOnPage.value ? new Set() : new Set(props.media.data.map((m) => m.id)));
const bulk = ref({ action: 'category', category_id: '', tag: '' });
function runBulk() {
    if (bulk.value.action === 'delete' && !window.confirm(`Delete ${selected.value.size} image(s)? Images that are in use will be kept.`)) return;
    router.post(`${base}/bulk`, { ids: [...selected.value], ...bulk.value }, { preserveScroll: true, onSuccess: () => (selected.value = new Set()) });
}

// Categories
const newCat = useForm({ name: '' });
const addCat = () => newCat.post(`${base}/categories`, { preserveScroll: true, onSuccess: () => newCat.reset() });
function renameCat(c: MediaCategory) {
    const name = window.prompt('New name for the category', c.name);
    if (name && name.trim() !== c.name) router.put(`${base}/categories/${c.id}`, { name }, { preserveScroll: true });
}
const delCat = (c: MediaCategory) => window.confirm(`Delete the category “${c.name}”?`) && router.delete(`${base}/categories/${c.id}`, { preserveScroll: true });
</script>

<template>
    <Head title="Media library · HRI Admin" />
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl">Media library</h1>
            <p class="mt-1 text-sm text-ink-muted">{{ stats.total }} images · {{ fileSize(stats.bytes) }} uploaded ·
                <button type="button" class="link" @click="f.alt = 'missing'">{{ stats.needsAlt }} need alternative text</button> ·
                <button type="button" class="link" @click="f.usage = 'unused'">{{ stats.unused }} unused</button></p>
        </div>
    </div>

    <form class="card mt-6 p-5" aria-labelledby="up-h" @submit.prevent="upload">
        <h2 id="up-h" class="font-serif text-xl">Upload images</h2>
        <label class="mt-3 flex cursor-pointer flex-col items-center justify-center border-2 border-dashed p-6 text-center" :class="dragging ? 'border-ink bg-paper-deep' : 'border-rule bg-paper'"
            @dragover.prevent="dragging = true" @dragleave="dragging = false" @drop.prevent="dragging = false; addFiles($event.dataTransfer?.files ?? null)">
            <span class="font-medium">Drop images here or <span class="link">choose files</span> (up to 50 at once)</span>
            <span class="mt-1 text-xs text-ink-muted">JPEG, PNG, WebP or GIF, max {{ Math.round(limits.maxKb / 1024) }} MB each. Files are checked, scanned, stripped of location data and optimised automatically.</span>
            <input type="file" multiple accept=".jpg,.jpeg,.png,.webp,.gif" class="sr-only" @change="addFiles(($event.target as HTMLInputElement).files); ($event.target as HTMLInputElement).value = ''" />
        </label>
        <ul v-if="up.files.length" class="mt-3 flex flex-wrap gap-2 text-xs">
            <li v-for="(file, i) in up.files" :key="i" class="flex items-center gap-1 border border-rule bg-white px-2 py-1">{{ file.name }} <span class="text-ink-muted">{{ fileSize(file.size) }}</span>
                <button type="button" class="text-alert" :aria-label="`Remove ${file.name}`" @click="up.files.splice(i, 1)">×</button></li>
        </ul>
        <div class="mt-4 grid gap-3 md:grid-cols-4">
            <div><label for="u-cat" class="field-label">Category</label>
                <select id="u-cat" v-model="up.category_id" class="field"><option value="">—</option><option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option></select></div>
            <div><label for="u-tags" class="field-label">Tags (comma separated)</label><input id="u-tags" v-model="up.tags" class="field" placeholder="e.g. foundation-day, 2026" /></div>
            <label class="flex items-end gap-2 pb-2 text-sm"><input v-model="up.is_private" type="checkbox" class="accent-ink" /> Private (admin portal only)</label>
            <div class="flex items-end"><button class="btn btn-primary w-full" :disabled="!up.files.length || up.processing">{{ up.processing ? 'Uploading…' : `Upload ${up.files.length || ''}` }}</button></div>
        </div>
        <progress v-if="up.progress" :value="up.progress.percentage" max="100" class="mt-3 w-full" />
        <p v-for="(e, i) in uploadErrors" :key="i" class="field-error" role="alert">{{ e }}</p>
        <p class="mt-2 text-xs text-ink-muted">After uploading, open each image to add alternative text. Images without it are flagged and cannot be placed on public pages. Identical files are detected and reused.</p>
    </form>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_16rem]">
        <section aria-labelledby="lib-h">
            <h2 id="lib-h" class="sr-only">Images</h2>
            <div class="grid gap-3 md:grid-cols-3 lg:grid-cols-7">
                <div class="lg:col-span-2"><label for="f-q" class="field-label">Search</label><input id="f-q" v-model="f.q" type="search" class="field" placeholder="Title, alt text, file name, tag, person or page…" /></div>
                <div><label for="f-c" class="field-label">Category</label>
                    <select id="f-c" v-model="f.category" class="field"><option value="">All</option><option value="none">Uncategorised</option><option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option></select></div>
                <div><label for="f-t" class="field-label">Tag</label>
                    <select id="f-t" v-model="f.tag" class="field"><option value="">All</option><option v-for="tg in tags" :key="tg" :value="tg">{{ tg }}</option></select></div>
                <div><label for="f-u" class="field-label">Usage</label>
                    <select id="f-u" v-model="f.usage" class="field"><option value="">Any</option><option value="used">In use</option><option value="unused">Not used</option></select></div>
                <div><label for="f-a" class="field-label">Accessibility</label>
                    <select id="f-a" v-model="f.alt" class="field"><option value="">Any</option><option value="missing">Missing alt text</option></select></div>
                <div><label for="f-s" class="field-label">Sort</label>
                    <select id="f-s" v-model="f.sort" class="field"><option value="newest">Newest</option><option value="oldest">Oldest</option><option value="title">Title</option><option value="largest">Largest file</option><option value="most-used">Most used</option></select></div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-3 border border-rule bg-paper-deep px-3 py-2 text-sm">
                <label class="flex items-center gap-2"><input type="checkbox" class="accent-ink" :checked="allOnPage" @change="toggleAll" /> Select page</label>
                <span>{{ selected.size }} selected · {{ media.total }} found</span>
                <template v-if="selected.size">
                    <label for="b-a" class="sr-only">Bulk action</label>
                    <select id="b-a" v-model="bulk.action" class="field w-auto py-1"><option value="category">Set category</option><option value="tag">Add tag</option><option v-if="can.delete" value="delete">Delete (unused only)</option></select>
                    <select v-if="bulk.action === 'category'" v-model="bulk.category_id" class="field w-auto py-1" aria-label="Category"><option value="">Uncategorised</option><option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option></select>
                    <input v-if="bulk.action === 'tag'" v-model="bulk.tag" class="field w-40 py-1" aria-label="Tag" placeholder="tag" />
                    <button type="button" class="btn btn-ghost px-3 py-1" @click="runBulk">Apply</button>
                </template>
            </div>

            <ul class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4 2xl:grid-cols-6">
                <li v-for="m in media.data" :key="m.id" class="card relative overflow-hidden" :class="selected.has(m.id) ? 'ring-2 ring-ink' : ''">
                    <input type="checkbox" class="absolute left-2 top-2 z-10 h-4 w-4 accent-ink" :checked="selected.has(m.id)" :aria-label="`Select ${m.title || 'image'}`" @change="toggle(m.id)" />
                    <Link :href="`${base}/${m.id}`" class="block">
                        <img :src="m.thumb ?? ''" :alt="m.alt ?? ''" loading="lazy" class="aspect-square w-full bg-paper-deep object-cover" />
                        <div class="p-2 text-xs">
                            <p class="truncate font-medium text-sm">{{ m.title || 'Untitled' }}</p>
                            <p class="text-ink-muted">{{ m.width }}×{{ m.height }} · {{ fileSize(m.size) }}</p>
                            <p class="text-ink-muted">{{ m.usages ? `Used in ${m.usages}` : 'Not used' }}<span v-if="m.category"> · {{ m.category }}</span></p>
                            <p class="mt-1 flex flex-wrap gap-1">
                                <span v-if="m.needs_alt" class="bg-alert px-1 font-semibold text-white">No alt text</span>
                                <span v-if="m.is_private" class="bg-ink px-1 text-white">Private</span>
                                <span v-if="m.is_decorative" class="bg-paper-deep px-1">Decorative</span>
                            </p>
                        </div>
                    </Link>
                </li>
            </ul>
            <p v-if="!media.data.length" class="mt-6 text-ink-muted">No images match these filters.</p>
            <nav v-if="media.links.length > 3" class="mt-6 flex flex-wrap gap-1" aria-label="Pages">
                <component :is="l.url ? Link : 'span'" v-for="(l, i) in media.links" :key="i" :href="l.url ?? undefined" preserve-scroll
                    class="border px-3 py-1 text-sm" :class="l.active ? 'border-ink bg-ink text-white' : 'border-rule'" :aria-current="l.active ? 'page' : undefined" v-html="l.label" />
            </nav>
        </section>

        <aside class="card h-fit p-4" aria-labelledby="cat-h">
            <h2 id="cat-h" class="font-serif text-lg">Categories</h2>
            <ul class="mt-2 divide-y divide-rule text-sm">
                <li v-for="c in categories" :key="c.id" class="flex items-center gap-2 py-1.5">
                    <button type="button" class="grow text-left hover:underline" @click="f.category = String(c.id)">{{ c.name }}</button>
                    <span class="text-xs text-ink-muted">{{ c.count }}</span>
                    <button type="button" class="text-xs underline" :aria-label="`Rename ${c.name}`" @click="renameCat(c)">Rename</button>
                    <button v-if="!c.system && !c.count" type="button" class="text-xs text-alert underline" :aria-label="`Delete ${c.name}`" @click="delCat(c)">Delete</button>
                </li>
            </ul>
            <form class="mt-3 flex gap-2" @submit.prevent="addCat">
                <label for="nc" class="sr-only">New category</label>
                <input id="nc" v-model="newCat.name" class="field py-1" placeholder="New category" required maxlength="120" />
                <button class="btn btn-ghost px-3 py-1" :disabled="newCat.processing">Add</button>
            </form>
            <p v-if="newCat.errors.name" class="field-error" role="alert">{{ newCat.errors.name }}</p>
        </aside>
    </div>
</template>
