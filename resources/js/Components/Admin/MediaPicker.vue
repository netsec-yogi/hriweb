<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { api, ApiError } from '@/admin-api';
import { fileSize } from '@/format';
import type { MediaItem, SharedProps } from '@/types';

/**
 * One picker for every image field: browse/search the library or upload new images (with alt text)
 * without leaving the editor. Built on the native <dialog> element (focus trap, Esc, inert background).
 */
const props = withDefaults(defineProps<{ multiple?: boolean; category?: string | null; startTab?: 'library' | 'upload'; title?: string }>(), {
    multiple: false, category: null, startTab: 'library', title: 'Choose an image',
});
const open = defineModel<boolean>('open', { default: false });
const emit = defineEmits<{ select: [items: MediaItem[]] }>();

const base = `${usePage<SharedProps>().props.admin!.prefix}/media`;
const dlg = ref<HTMLDialogElement>();
const tab = ref<'library' | 'upload'>(props.startTab);
const q = ref('');
const cat = ref<string>('');
const items = ref<MediaItem[]>([]);
const next = ref<number | null>(1);
const loading = ref(false);
const error = ref('');
const chosen = ref<Map<number, MediaItem>>(new Map());
const categories = ref<{ id: number; name: string; slug: string }[]>([]);
const status = ref('');

interface Pending { file: File; url: string; alt: string; title: string; decorative: boolean; caption: string; credit: string; err?: string }
const pending = ref<Pending[]>([]);
const uploadCat = ref<string>('');
const uploading = ref(false);

let timer: number | undefined;
async function load(reset = false) {
    if (reset) { items.value = []; next.value = 1; }
    if (!next.value || loading.value) return;
    loading.value = true; error.value = '';
    try {
        const params = new URLSearchParams({ page: String(next.value), pickable: '1', q: q.value, ...(cat.value ? { category: cat.value } : {}), ...(categories.value.length ? {} : { with_categories: '1' }) });
        const r = await api<{ data: MediaItem[]; next: number | null; total: number; categories: any[] | null }>(`${base}?${params}`);
        if (r.categories) {
            categories.value = r.categories;
            const def = r.categories.find((c) => c.slug === props.category);
            if (def && !uploadCat.value) uploadCat.value = String(def.id);
            // Open on the field's own category (e.g. faculty photos for a profile); "All categories" is one click away.
            if (def && !cat.value && reset) { cat.value = String(def.id); loading.value = false; return; }
        }
        items.value.push(...r.data);
        next.value = r.next;
        status.value = `${r.total} image${r.total === 1 ? '' : 's'} found`;
    } catch (e) {
        error.value = (e as Error).message;
    } finally {
        loading.value = false;
    }
}
watch([q, cat], () => { clearTimeout(timer); timer = window.setTimeout(() => load(true), 300); });

watch(open, async (v) => {
    if (v) {
        tab.value = props.startTab; chosen.value = new Map(); error.value = '';
        await nextTick(); dlg.value?.showModal();
        if (!items.value.length) load(true);
    } else if (dlg.value?.open) dlg.value.close();
});
const close = () => { open.value = false; };

function toggle(m: MediaItem) {
    if (m.needs_alt) { error.value = `“${m.title ?? 'This image'}” has no alternative text. Add it in the Media Library (or mark it decorative) before using it.`; return; }
    error.value = '';
    const c = new Map(props.multiple ? chosen.value : []);
    c.has(m.id) ? c.delete(m.id) : c.set(m.id, m);
    chosen.value = c;
    if (!props.multiple && c.size) confirm();
}
function confirm() {
    emit('select', [...chosen.value.values()]);
    close();
}

function addFiles(list: FileList | null) {
    for (const f of Array.from(list ?? [])) {
        pending.value.push({ file: f, url: URL.createObjectURL(f), alt: '', title: f.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' '), decorative: false, caption: '', credit: '' });
    }
}
const onDrop = (e: DragEvent) => addFiles(e.dataTransfer?.files ?? null);
function removePending(i: number) { URL.revokeObjectURL(pending.value[i].url); pending.value.splice(i, 1); }
const canUpload = computed(() => pending.value.length > 0 && pending.value.every((p) => p.decorative || p.alt.trim().length >= 3));

async function upload() {
    uploading.value = true; error.value = '';
    pending.value.forEach((p) => (p.err = undefined));
    const fd = new FormData();
    pending.value.forEach((p, i) => {
        fd.append(`files[${i}]`, p.file);
        fd.append(`meta[${i}][alt]`, p.alt); fd.append(`meta[${i}][title]`, p.title);
        fd.append(`meta[${i}][caption]`, p.caption); fd.append(`meta[${i}][credit]`, p.credit);
        fd.append(`meta[${i}][is_decorative]`, p.decorative ? '1' : '0');
    });
    if (uploadCat.value) fd.append('category_id', uploadCat.value);
    fd.append('require_alt', '1');
    try {
        const r = await api<{ data: MediaItem[]; message: string }>(base, { method: 'POST', body: fd });
        pending.value.forEach((p) => URL.revokeObjectURL(p.url));
        pending.value = [];
        status.value = r.message;
        emit('select', props.multiple ? r.data : r.data.slice(0, 1));
        items.value = [];
        close();
    } catch (e) {
        error.value = (e as Error).message;
        if (e instanceof ApiError) {
            for (const [k, v] of Object.entries(e.errors)) {
                const m = k.match(/^(?:files|meta)\.(\d+)/);
                if (m && pending.value[+m[1]]) pending.value[+m[1]].err = v[0];
            }
        }
    } finally {
        uploading.value = false;
    }
}
onBeforeUnmount(() => pending.value.forEach((p) => URL.revokeObjectURL(p.url)));
</script>

<template>
    <dialog ref="dlg" class="m-auto w-[min(72rem,96vw)] max-h-[92vh] border border-rule bg-white p-0 text-ink shadow-2xl backdrop:bg-ink/60" aria-labelledby="mp-title" @close="open = false">
        <div class="flex items-center justify-between border-b border-rule bg-paper-deep px-5 py-3">
            <h2 id="mp-title" class="font-serif text-xl">{{ title }}</h2>
            <button type="button" class="btn btn-ghost px-3 py-1" @click="close">Close<span class="sr-only"> image picker</span></button>
        </div>
        <div class="flex gap-1 border-b border-rule px-5 pt-3" role="tablist">
            <button type="button" role="tab" :aria-selected="tab === 'library'" class="px-4 py-2 text-sm font-medium" :class="tab === 'library' ? 'border-b-2 border-ink' : 'text-ink-muted'" @click="tab = 'library'">Media Library</button>
            <button type="button" role="tab" :aria-selected="tab === 'upload'" class="px-4 py-2 text-sm font-medium" :class="tab === 'upload' ? 'border-b-2 border-ink' : 'text-ink-muted'" @click="tab = 'upload'">Upload new</button>
        </div>
        <p class="sr-only" aria-live="polite">{{ status }}</p>
        <p v-if="error" class="mx-5 mt-3 border-l-4 border-alert bg-[#fbeeec] p-3 text-sm" role="alert">{{ error }}</p>

        <div v-show="tab === 'library'" class="p-5">
            <div class="flex flex-wrap gap-3">
                <div class="grow"><label for="mp-q" class="sr-only">Search images</label>
                    <input id="mp-q" v-model="q" type="search" class="field" placeholder="Search by title, alt text, file name, tag or where it is used…" /></div>
                <div><label for="mp-c" class="sr-only">Category</label>
                    <select id="mp-c" v-model="cat" class="field"><option value="">All categories</option><option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option></select></div>
            </div>
            <ul class="mt-4 grid max-h-[55vh] grid-cols-2 gap-3 overflow-y-auto sm:grid-cols-4 lg:grid-cols-6" aria-label="Library images">
                <li v-for="m in items" :key="m.id">
                    <button type="button" class="group relative block w-full border-2 text-left focus-visible:outline-offset-2" :class="chosen.has(m.id) ? 'border-ink' : 'border-transparent hover:border-rule'"
                        :aria-pressed="chosen.has(m.id)" :title="m.title ?? ''" @click="toggle(m)">
                        <img :src="m.thumb ?? ''" alt="" loading="lazy" class="aspect-square w-full bg-paper-deep object-cover" />
                        <span class="block truncate px-1 py-1 text-xs">{{ m.title || 'Untitled' }}</span>
                        <span class="sr-only">{{ m.alt ? `Alternative text: ${m.alt}` : 'No alternative text' }}</span>
                        <span v-if="m.needs_alt" class="absolute left-1 top-1 bg-alert px-1 text-[10px] font-semibold text-white">No alt text</span>
                        <span v-if="chosen.has(m.id)" class="absolute right-1 top-1 bg-ink px-1.5 text-xs text-white" aria-hidden="true">✓</span>
                    </button>
                </li>
            </ul>
            <p v-if="!loading && !items.length" class="mt-6 text-sm text-ink-muted">No images found. Use “Upload new” to add one.</p>
            <div class="mt-4 flex items-center gap-3">
                <button v-if="next" type="button" class="btn btn-ghost" :disabled="loading" @click="load()">{{ loading ? 'Loading…' : 'Load more' }}</button>
                <template v-if="multiple">
                    <span class="ml-auto text-sm">{{ chosen.size }} selected</span>
                    <button type="button" class="btn btn-primary" :disabled="!chosen.size" @click="confirm">Use selected</button>
                </template>
            </div>
        </div>

        <div v-show="tab === 'upload'" class="p-5">
            <label class="flex cursor-pointer flex-col items-center justify-center border-2 border-dashed border-rule bg-paper p-6 text-center hover:border-ink"
                @dragover.prevent @drop.prevent="onDrop">
                <span class="font-medium">Drop images here or <span class="link">choose files</span></span>
                <span class="mt-1 text-xs text-ink-muted">JPEG, PNG, WebP or GIF · up to 15 MB each{{ multiple ? ' · several at once' : '' }}</span>
                <input type="file" class="sr-only" accept=".jpg,.jpeg,.png,.webp,.gif" :multiple="multiple" @change="addFiles(($event.target as HTMLInputElement).files); ($event.target as HTMLInputElement).value = ''" />
            </label>
            <div v-if="pending.length" class="mt-4 max-h-[48vh] space-y-3 overflow-y-auto">
                <div v-for="(p, i) in pending" :key="p.url" class="grid gap-3 border border-rule p-3 md:grid-cols-[7rem_1fr]">
                    <img :src="p.url" alt="" class="h-28 w-28 bg-paper-deep object-contain" />
                    <div class="grid gap-2 md:grid-cols-2">
                        <p class="text-xs text-ink-muted md:col-span-2">{{ p.file.name }} · {{ fileSize(p.file.size) }}</p>
                        <div class="md:col-span-2"><label :for="`mp-alt-${i}`" class="field-label">Alternative text<span v-if="!p.decorative" class="text-alert" aria-hidden="true"> *</span></label>
                            <input :id="`mp-alt-${i}`" v-model="p.alt" class="field" :disabled="p.decorative" :required="!p.decorative" maxlength="500" placeholder="Describe what the image shows, e.g. “Prof. A. Sen lecturing in the main auditorium”" /></div>
                        <label class="flex items-center gap-2 text-sm md:col-span-2"><input v-model="p.decorative" type="checkbox" class="accent-ink" /> Decorative only (conveys no information; screen readers skip it)</label>
                        <div><label :for="`mp-t-${i}`" class="field-label">Title</label><input :id="`mp-t-${i}`" v-model="p.title" class="field" maxlength="255" /></div>
                        <div><label :for="`mp-cr-${i}`" class="field-label">Credit / copyright</label><input :id="`mp-cr-${i}`" v-model="p.credit" class="field" maxlength="500" placeholder="e.g. Photo: HRI / A. Kumar" /></div>
                        <div class="md:col-span-2"><label :for="`mp-ca-${i}`" class="field-label">Caption</label><input :id="`mp-ca-${i}`" v-model="p.caption" class="field" maxlength="1000" /></div>
                        <p v-if="p.err" class="field-error md:col-span-2" role="alert">{{ p.err }}</p>
                        <button type="button" class="justify-self-start text-xs text-alert underline" @click="removePending(i)">Remove</button>
                    </div>
                </div>
            </div>
            <div class="mt-4 flex flex-wrap items-end gap-3">
                <div><label for="mp-uc" class="field-label">Category</label>
                    <select id="mp-uc" v-model="uploadCat" class="field"><option value="">—</option><option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option></select></div>
                <button type="button" class="btn btn-primary ml-auto" :disabled="!canUpload || uploading" @click="upload">{{ uploading ? 'Uploading…' : `Upload ${pending.length || ''} and use` }}</button>
            </div>
            <p v-if="pending.length && !canUpload" class="mt-2 text-xs text-ink-muted">Each image needs alternative text (at least 3 characters) or must be marked decorative.</p>
        </div>
    </dialog>
</template>
