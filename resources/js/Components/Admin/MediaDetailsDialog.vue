<script setup lang="ts">
import { nextTick, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { api } from '@/admin-api';
import type { MediaItem, SharedProps } from '@/types';

/** Quick metadata editor for a library image, usable from any content form. Changes apply everywhere it is used. */
const props = defineProps<{ item: MediaItem }>();
const open = defineModel<boolean>('open', { default: false });
const emit = defineEmits<{ updated: [m: MediaItem] }>();
const prefix = usePage<SharedProps>().props.admin!.prefix;
const dlg = ref<HTMLDialogElement>();
const form = ref({ title: '', alt: '', is_decorative: false, caption: '', credit: '', source: '', focal_x: 50, focal_y: 50 });
const error = ref('');
const saving = ref(false);

watch(open, async (v) => {
    if (v) {
        const i = props.item;
        form.value = { title: i.title ?? '', alt: i.alt ?? '', is_decorative: i.is_decorative, caption: i.caption ?? '', credit: i.credit ?? '', source: i.source ?? '', focal_x: i.focal_x, focal_y: i.focal_y };
        error.value = '';
        await nextTick(); dlg.value?.showModal();
    } else dlg.value?.close();
});
function setFocal(e: MouseEvent) {
    const r = (e.currentTarget as HTMLElement).getBoundingClientRect();
    form.value.focal_x = Math.round(((e.clientX - r.left) / r.width) * 100);
    form.value.focal_y = Math.round(((e.clientY - r.top) / r.height) * 100);
}
async function save() {
    if (!form.value.is_decorative && form.value.alt.trim().length < 3) { error.value = 'Alternative text is required (or mark the image as decorative).'; return; }
    saving.value = true; error.value = '';
    try {
        const r = await api<{ data: MediaItem }>(`${prefix}/media/${props.item.id}`, { method: 'PUT', body: form.value });
        emit('updated', r.data);
        open.value = false;
    } catch (e) { error.value = (e as Error).message; } finally { saving.value = false; }
}
</script>

<template>
    <dialog ref="dlg" class="m-auto w-[min(44rem,96vw)] border border-rule bg-white p-0 backdrop:bg-ink/60" aria-labelledby="md-t" @close="open = false">
        <form class="grid gap-3 p-5" @submit.prevent="save">
            <h2 id="md-t" class="font-serif text-xl">Image details</h2>
            <p class="text-xs text-ink-muted">Changes apply wherever this image is used ({{ item.usages ?? 'n/a' }} place(s)).</p>
            <div>
                <p class="field-label">Focal point <span class="font-normal text-ink-muted">(click the image; keeps the subject visible when cropped to fit)</span></p>
                <div class="relative inline-block cursor-crosshair" @click="setFocal">
                    <img :src="item.preview ?? item.thumb ?? ''" alt="" class="max-h-56 w-auto" />
                    <span class="pointer-events-none absolute h-5 w-5 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-gold/80 shadow" :style="{ left: `${form.focal_x}%`, top: `${form.focal_y}%` }" aria-hidden="true" />
                </div>
                <div class="mt-1 flex gap-3 text-sm">
                    <label>X % <input v-model.number="form.focal_x" type="number" min="0" max="100" class="field w-20" /></label>
                    <label>Y % <input v-model.number="form.focal_y" type="number" min="0" max="100" class="field w-20" /></label>
                </div>
            </div>
            <div><label for="md-alt" class="field-label">Alternative text<span v-if="!form.is_decorative" class="text-alert" aria-hidden="true"> *</span></label>
                <input id="md-alt" v-model="form.alt" class="field" maxlength="500" :disabled="form.is_decorative" /></div>
            <label class="flex items-center gap-2 text-sm"><input v-model="form.is_decorative" type="checkbox" class="accent-ink" /> Decorative only</label>
            <div class="grid gap-3 md:grid-cols-2">
                <div><label for="md-ti" class="field-label">Title</label><input id="md-ti" v-model="form.title" class="field" maxlength="255" /></div>
                <div><label for="md-cr" class="field-label">Credit / copyright</label><input id="md-cr" v-model="form.credit" class="field" maxlength="500" /></div>
                <div class="md:col-span-2"><label for="md-ca" class="field-label">Caption</label><input id="md-ca" v-model="form.caption" class="field" maxlength="1000" /></div>
                <div class="md:col-span-2"><label for="md-so" class="field-label">Photographer / source</label><input id="md-so" v-model="form.source" class="field" maxlength="500" /></div>
            </div>
            <p v-if="error" class="field-error" role="alert">{{ error }}</p>
            <div class="flex flex-wrap items-center gap-2">
                <button class="btn btn-primary" :disabled="saving">Save</button>
                <button type="button" class="btn btn-ghost" @click="open = false">Cancel</button>
                <a :href="`${prefix}/media/${item.id}`" target="_blank" class="link ml-auto text-sm">Crop, replace or view usage in the Media Library ↗</a>
            </div>
        </form>
    </dialog>
</template>
