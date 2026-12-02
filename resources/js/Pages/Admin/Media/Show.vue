<script setup lang="ts">
import { computed, ref } from 'vue';
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { fileSize } from '@/format';
import type { MediaCategory, MediaItem, SharedProps } from '@/types';

interface Crop { x?: number; y?: number; w?: number; h?: number; rotate?: number }
const props = defineProps<{
    item: MediaItem & { original_name: string | null; version: number; crop: Crop; legacy_path: string | null; sha256: string; color: string | null; master: string;
        variants: { name: string; w: number; h: number; formats: string[]; url: string }[] };
    usages: { type: string; field: string; title: string; edit: string | null; public: string | null }[];
    categories: MediaCategory[]; can: { delete: boolean };
}>();
const base = `${usePage<SharedProps>().props.admin!.prefix}/media`;
const url = `${base}/${props.item.id}`;

const meta = useForm({
    title: props.item.title ?? '', alt: props.item.alt ?? '', is_decorative: props.item.is_decorative, caption: props.item.caption ?? '',
    description: props.item.description ?? '', credit: props.item.credit ?? '', source: props.item.source ?? '',
    category_id: props.item.category_id ? String(props.item.category_id) : '', tags: props.item.tags.join(', '), is_private: props.item.is_private,
});
const saveMeta = () => meta.transform((d) => ({ ...d, category_id: d.category_id || null })).put(url, { preserveScroll: true });

// Crop, rotate and focal point — edited on an uncropped preview of the master, applied on the server.
const rotate = ref<number>(props.item.crop.rotate ?? 0);
const crop = ref({ x: props.item.crop.x ?? 0, y: props.item.crop.y ?? 0, w: props.item.crop.w ?? 100, h: props.item.crop.h ?? 100 });
const focal = ref({ x: props.item.focal_x, y: props.item.focal_y });
const mode = ref<'crop' | 'focal'>('crop');
const ratio = ref<string>('free');
const stage = ref<HTMLElement>();
const previewSrc = computed(() => `${props.item.master}?rotate=${rotate.value}`);
const natural = ref({ w: 1, h: 1 });
let drag: { x: number; y: number } | null = null;
const pct = (e: PointerEvent) => {
    const r = stage.value!.getBoundingClientRect();
    return { x: Math.min(100, Math.max(0, ((e.clientX - r.left) / r.width) * 100)), y: Math.min(100, Math.max(0, ((e.clientY - r.top) / r.height) * 100)) };
};
function down(e: PointerEvent) {
    const p = pct(e);
    if (mode.value === 'focal') { focal.value = { x: Math.round(p.x), y: Math.round(p.y) }; return; }
    drag = p; (e.target as HTMLElement).setPointerCapture(e.pointerId);
    crop.value = { x: p.x, y: p.y, w: 1, h: 1 };
}
function moveP(e: PointerEvent) {
    if (!drag) return;
    const p = pct(e);
    let w = Math.abs(p.x - drag.x), h = Math.abs(p.y - drag.y);
    const r = ratio.value === 'free' ? 0 : ratio.value.split(':').map(Number).reduce((a, b) => a / b);
    if (r) h = Math.min(100, (w * natural.value.w) / r / natural.value.h);
    crop.value = { x: Math.min(p.x, drag.x), y: Math.min(p.y, drag.y), w: Math.max(1, w), h: Math.max(1, h) };
    if (crop.value.y + crop.value.h > 100) crop.value.h = 100 - crop.value.y;
}
const up = () => (drag = null);
function applyRatio() {
    if (ratio.value === 'free') return;
    const r = ratio.value.split(':').map(Number).reduce((a, b) => a / b);
    const imgR = natural.value.w / natural.value.h;
    crop.value = r > imgR ? { x: 0, w: 100, h: (imgR / r) * 100, y: (100 - (imgR / r) * 100) / 2 } : { y: 0, h: 100, w: (r / imgR) * 100, x: (100 - (r / imgR) * 100) / 2 };
}
const resetCrop = () => (crop.value = { x: 0, y: 0, w: 100, h: 100 });
const turn = () => { rotate.value = (rotate.value + 90) % 360; resetCrop(); };
const fix = (n: number) => Math.round(n * 100) / 100;
const savingCrop = ref(false);
function saveCrop() {
    savingCrop.value = true;
    router.put(url, { crop: { x: fix(crop.value.x), y: fix(crop.value.y), w: fix(crop.value.w), h: fix(crop.value.h), rotate: rotate.value }, focal_x: focal.value.x, focal_y: focal.value.y },
        { preserveScroll: true, onFinish: () => (savingCrop.value = false) });
}

const rep = useForm<{ file: File | null }>({ file: null });
const replace = () => window.confirm(`Replace this image everywhere it is used (${props.usages.length} place(s))? Crop and focal point are reset.`)
    && rep.post(`${url}/replace`, { forceFormData: true, preserveScroll: true, onSuccess: () => rep.reset() });
const destroy = () => window.confirm('Delete this image permanently?') && router.delete(url);
const copied = ref(false);
const copy = async () => { await navigator.clipboard.writeText(props.item.embed); copied.value = true; };
</script>

<template>
    <Head :title="`${item.title || 'Image'} · Media library`" />
    <p class="text-sm"><Link :href="base" class="link">Media library</Link></p>
    <h1 class="mt-1 font-serif text-3xl">{{ item.title || 'Untitled image' }}</h1>
    <p v-if="item.needs_alt" class="mt-3 border-l-4 border-alert bg-[#fbeeec] p-3 text-sm" role="alert">This image has no alternative text. Add it (or mark the image decorative) before it can be used on public pages.</p>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_26rem]">
        <section class="card p-4" aria-labelledby="ed-h">
            <div class="flex flex-wrap items-center gap-2">
                <h2 id="ed-h" class="mr-auto font-serif text-xl">Crop, rotate &amp; focal point</h2>
                <div role="radiogroup" aria-label="Editing mode" class="flex text-sm">
                    <button type="button" role="radio" :aria-checked="mode === 'crop'" class="border border-rule px-3 py-1" :class="mode === 'crop' ? 'bg-ink text-white' : ''" @click="mode = 'crop'">Crop</button>
                    <button type="button" role="radio" :aria-checked="mode === 'focal'" class="border border-rule px-3 py-1" :class="mode === 'focal' ? 'bg-ink text-white' : ''" @click="mode = 'focal'">Focal point</button>
                </div>
                <label for="ratio" class="sr-only">Aspect ratio</label>
                <select id="ratio" v-model="ratio" class="field w-auto py-1 text-sm" @change="applyRatio">
                    <option value="free">Free</option><option value="1:1">1:1 square</option><option value="4:5">4:5 portrait</option><option value="4:3">4:3</option><option value="16:9">16:9 banner</option><option value="21:9">21:9 wide banner</option>
                </select>
                <button type="button" class="btn btn-ghost px-3 py-1 text-sm" @click="turn">Rotate 90°</button>
                <button type="button" class="btn btn-ghost px-3 py-1 text-sm" @click="resetCrop">Reset crop</button>
            </div>
            <div ref="stage" class="relative mt-3 inline-block max-w-full touch-none select-none overflow-hidden" :class="mode === 'focal' ? 'cursor-crosshair' : 'cursor-cell'"
                @pointerdown="down" @pointermove="moveP" @pointerup="up">
                <img :src="previewSrc" alt="" class="block max-h-[60vh] w-auto max-w-full" draggable="false" @load="natural = { w: ($event.target as HTMLImageElement).naturalWidth, h: ($event.target as HTMLImageElement).naturalHeight }" />
                <div class="pointer-events-none absolute border-2 border-white outline outline-1 outline-ink" :style="{ left: `${crop.x}%`, top: `${crop.y}%`, width: `${crop.w}%`, height: `${crop.h}%`, boxShadow: '0 0 0 9999px rgba(20,33,61,.55)' }" aria-hidden="true" />
                <span class="pointer-events-none absolute h-5 w-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-gold shadow" :style="{ left: `${focal.x}%`, top: `${focal.y}%` }" aria-hidden="true" />
            </div>
            <fieldset class="mt-3 flex flex-wrap gap-3 text-sm">
                <legend class="sr-only">Crop area and focal point in percent</legend>
                <label>Left % <input v-model.number="crop.x" type="number" min="0" max="99" step="0.5" class="field w-20 py-1" /></label>
                <label>Top % <input v-model.number="crop.y" type="number" min="0" max="99" step="0.5" class="field w-20 py-1" /></label>
                <label>Width % <input v-model.number="crop.w" type="number" min="1" max="100" step="0.5" class="field w-20 py-1" /></label>
                <label>Height % <input v-model.number="crop.h" type="number" min="1" max="100" step="0.5" class="field w-20 py-1" /></label>
                <label>Focal X % <input v-model.number="focal.x" type="number" min="0" max="100" class="field w-20 py-1" /></label>
                <label>Focal Y % <input v-model.number="focal.y" type="number" min="0" max="100" class="field w-20 py-1" /></label>
            </fieldset>
            <p class="mt-2 text-xs text-ink-muted">Drag on the image to crop; choose “Focal point” and click the subject so it stays visible when layouts crop the image. The original is kept, so you can re-crop at any time. All sizes (thumbnail to large, JPEG/PNG and WebP) are regenerated on save.</p>
            <button type="button" class="btn btn-primary mt-3" :disabled="savingCrop" @click="saveCrop">{{ savingCrop ? 'Regenerating…' : 'Apply crop & focal point' }}</button>

            <h3 class="mt-8 font-serif text-lg">Current published version</h3>
            <img :src="item.preview ?? ''" :alt="item.alt ?? ''" class="mt-2 max-h-72 w-auto border border-rule" :style="{ backgroundColor: item.color ?? undefined }" />
            <table class="mt-3 w-full text-left text-xs">
                <caption class="sr-only">Generated sizes</caption>
                <thead><tr><th scope="col" class="py-1">Size</th><th scope="col">Pixels</th><th scope="col">Formats</th></tr></thead>
                <tbody class="divide-y divide-rule"><tr v-for="v in item.variants" :key="v.name"><td class="py-1"><a :href="v.url" target="_blank" class="link">{{ v.name }}</a></td><td>{{ v.w }}×{{ v.h }}</td><td>{{ v.formats.join(', ') }}</td></tr></tbody>
            </table>
        </section>

        <div class="space-y-6">
            <form class="card grid gap-3 p-4" aria-labelledby="md-h" @submit.prevent="saveMeta">
                <h2 id="md-h" class="font-serif text-xl">Details</h2>
                <div><label for="m-alt" class="field-label">Alternative text<span v-if="!meta.is_decorative" class="text-alert" aria-hidden="true"> *</span></label>
                    <textarea id="m-alt" v-model="meta.alt" rows="2" class="field" maxlength="500" :disabled="meta.is_decorative" aria-describedby="m-alt-h" />
                    <p id="m-alt-h" class="mt-1 text-xs text-ink-muted">Describe what the image shows for people who cannot see it. Do not start with “Image of”.</p>
                    <p v-if="meta.errors.alt" class="field-error" role="alert">{{ meta.errors.alt }}</p></div>
                <label class="flex items-center gap-2 text-sm"><input v-model="meta.is_decorative" type="checkbox" class="accent-ink" /> Decorative only (screen readers skip it)</label>
                <div><label for="m-t" class="field-label">Title</label><input id="m-t" v-model="meta.title" class="field" maxlength="255" /></div>
                <div><label for="m-c" class="field-label">Caption</label><textarea id="m-c" v-model="meta.caption" rows="2" class="field" maxlength="1000" /></div>
                <div><label for="m-d" class="field-label">Description (internal)</label><textarea id="m-d" v-model="meta.description" rows="2" class="field" maxlength="5000" /></div>
                <div><label for="m-cr" class="field-label">Copyright / attribution</label><input id="m-cr" v-model="meta.credit" class="field" maxlength="500" placeholder="e.g. © HRI. Photo: A. Kumar" /></div>
                <div><label for="m-s" class="field-label">Photographer / source</label><input id="m-s" v-model="meta.source" class="field" maxlength="500" /></div>
                <div><label for="m-cat" class="field-label">Category</label>
                    <select id="m-cat" v-model="meta.category_id" class="field"><option value="">—</option><option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option></select></div>
                <div><label for="m-tg" class="field-label">Tags (comma separated)</label><input id="m-tg" v-model="meta.tags" class="field" /></div>
                <label class="flex items-center gap-2 text-sm"><input v-model="meta.is_private" type="checkbox" class="accent-ink" :disabled="usages.length > 0 && !item.is_private" /> Private (admin portal only{{ usages.length && !item.is_private ? '; not possible while in use' : '' }})</label>
                <p v-if="meta.errors.is_private" class="field-error" role="alert">{{ meta.errors.is_private }}</p>
                <button class="btn btn-primary justify-self-start" :disabled="meta.processing">Save details</button>
            </form>

            <section class="card p-4" aria-labelledby="us-h">
                <h2 id="us-h" class="font-serif text-xl">Where this image is used</h2>
                <p v-if="!usages.length" class="mt-2 text-sm text-ink-muted">Not used anywhere.</p>
                <ul v-else class="mt-2 divide-y divide-rule text-sm">
                    <li v-for="(u, i) in usages" :key="i" class="py-2">
                        <span class="text-xs uppercase tracking-wide text-ink-muted">{{ u.type }} · {{ u.field }}</span><br />
                        <Link v-if="u.edit" :href="u.edit" class="link">{{ u.title }}</Link><span v-else>{{ u.title }}</span>
                        <a v-if="u.public" :href="u.public" target="_blank" class="ml-2 text-xs underline">view ↗</a>
                    </li>
                </ul>
            </section>

            <form class="card grid gap-3 p-4" aria-labelledby="rp-h" @submit.prevent="replace">
                <h2 id="rp-h" class="font-serif text-xl">Replace file</h2>
                <p class="text-sm text-ink-muted">Upload a new version. Every page, profile and post using this image shows the new file immediately; nothing else needs editing.</p>
                <label for="rp-f" class="sr-only">New image file</label>
                <input id="rp-f" type="file" accept=".jpg,.jpeg,.png,.webp,.gif" class="field" required @input="rep.file = ($event.target as HTMLInputElement).files?.[0] ?? null" />
                <p v-if="rep.errors.file" class="field-error" role="alert">{{ rep.errors.file }}</p>
                <button class="btn btn-ghost justify-self-start" :disabled="!rep.file || rep.processing">Replace everywhere</button>
            </form>

            <section class="card p-4 text-sm" aria-labelledby="in-h">
                <h2 id="in-h" class="font-serif text-xl">File information</h2>
                <dl class="mt-2 grid grid-cols-[8rem_1fr] gap-x-3 gap-y-1">
                    <dt class="text-ink-muted">Dimensions</dt><dd>{{ item.width }}×{{ item.height }} px</dd>
                    <dt class="text-ink-muted">Uploaded file</dt><dd>{{ fileSize(item.size) }} · {{ item.mime }}</dd>
                    <dt class="text-ink-muted">Original name</dt><dd class="break-all">{{ item.original_name || '—' }}</dd>
                    <dt class="text-ink-muted">Uploaded</dt><dd>{{ item.uploaded_at ? new Date(item.uploaded_at).toLocaleString('en-IN') : '—' }}<span v-if="item.uploader"> by {{ item.uploader }}</span></dd>
                    <dt class="text-ink-muted">Version</dt><dd>{{ item.version }}</dd>
                    <dt v-if="item.legacy_path" class="text-ink-muted">Old website URL</dt><dd v-if="item.legacy_path" class="break-all">{{ item.legacy_path }}</dd>
                    <dt class="text-ink-muted">Checksum</dt><dd class="break-all font-mono text-xs">{{ item.sha256.slice(0, 16) }}…</dd>
                </dl>
                <p class="mt-3 text-xs text-ink-muted">Stable address for rich text (prefer the editor's “Insert image” button):</p>
                <div class="mt-1 flex gap-2"><code class="grow break-all bg-paper-deep px-2 py-1 text-xs">{{ item.embed }}</code><button type="button" class="btn btn-ghost px-2 py-1 text-xs" @click="copy">{{ copied ? 'Copied' : 'Copy' }}</button></div>
            </section>

            <section v-if="can.delete" class="card p-4" aria-labelledby="dl-h">
                <h2 id="dl-h" class="font-serif text-xl">Delete</h2>
                <p v-if="usages.length" class="mt-2 text-sm">This image is in use and cannot be deleted. Remove it from the content listed above first, or use “Replace file”.</p>
                <button v-else type="button" class="btn btn-danger mt-2" @click="destroy">Delete image</button>
            </section>
        </div>
    </div>
</template>
