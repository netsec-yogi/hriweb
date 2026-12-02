<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import MediaPicker from './MediaPicker.vue';
import MediaDetailsDialog from './MediaDetailsDialog.vue';
import { useMediaMap } from './media-map';
import type { MediaItem, SharedProps } from '@/types';

/** An image slot in any editor. Stores the library id only; the file, alt text and sizes come from the library. */
const props = defineProps<{ id: string; label: string; required?: boolean; category?: string | null; help?: string; error?: string }>();
const model = defineModel<number | string | null>();
const prefix = usePage<SharedProps>().props.admin!.prefix;
const { map, ensure, put } = useMediaMap(prefix);
const picker = ref(false);
const startTab = ref<'library' | 'upload'>('library');
const details = ref(false);
const preview = ref<HTMLDialogElement>();

const item = computed<MediaItem | null>(() => (typeof model.value === 'number' || (typeof model.value === 'string' && /^\d+$/.test(model.value)) ? map[Number(model.value)] ?? null : null));
const legacy = computed(() => (typeof model.value === 'string' && !/^\d+$/.test(model.value) ? model.value : null));
onMounted(() => item.value === null && model.value && !legacy.value && ensure([Number(model.value)]));
watch(model, (v) => v && !legacy.value && ensure([Number(v)]));

const openPicker = (tab: 'library' | 'upload') => { startTab.value = tab; picker.value = true; };
const pick = (items: MediaItem[]) => { if (items[0]) { put(items); model.value = items[0].id; } };
const remove = () => { if (window.confirm('Remove this image from the content? (It stays in the Media Library.)')) model.value = null; };
const updated = (m: MediaItem) => put([m]);
</script>

<template>
    <div :id="id" role="group" :aria-labelledby="`${id}-l`" :aria-describedby="[help && `${id}-h`, error && `${id}-e`].filter(Boolean).join(' ') || undefined">
        <p :id="`${id}-l`" class="field-label">{{ label }}<span v-if="required" class="text-alert" aria-hidden="true"> *</span></p>
        <div class="flex flex-wrap items-start gap-4 border border-rule bg-paper p-3">
            <div class="h-28 w-28 shrink-0 bg-paper-deep">
                <img v-if="item?.thumb" :src="item.thumb" :alt="item.alt ?? ''" class="h-28 w-28 object-cover" />
                <img v-else-if="legacy" :src="legacy" alt="" class="h-28 w-28 object-cover" />
                <span v-else class="flex h-full items-center justify-center text-xs text-ink-muted">No image</span>
            </div>
            <div class="min-w-0 grow text-sm">
                <template v-if="item">
                    <p class="font-medium">{{ item.title || 'Untitled image' }}</p>
                    <p class="text-ink-muted">{{ item.width }}×{{ item.height }} px<span v-if="item.category"> · {{ item.category }}</span></p>
                    <p class="mt-1"><span class="text-ink-muted">Alt text:</span> {{ item.is_decorative ? '(decorative)' : item.alt || '—' }}</p>
                    <p v-if="item.needs_alt" class="mt-1 font-medium text-alert">Add alternative text before saving.</p>
                </template>
                <p v-else-if="legacy" class="text-ink-muted">Legacy image <code class="break-all">{{ legacy }}</code> — choose a library image to replace it.</p>
                <p v-else-if="model" class="text-ink-muted">Loading…</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    <button type="button" class="btn btn-ghost px-2 py-1 text-xs" @click="openPicker('upload')">Upload new image</button>
                    <button type="button" class="btn btn-ghost px-2 py-1 text-xs" @click="openPicker('library')">{{ model ? 'Replace…' : 'Select from Media Library' }}</button>
                    <template v-if="item">
                        <button type="button" class="btn btn-ghost px-2 py-1 text-xs" @click="preview?.showModal()">Preview</button>
                        <button type="button" class="btn btn-ghost px-2 py-1 text-xs" @click="details = true">Edit image details</button>
                    </template>
                    <button v-if="model" type="button" class="px-2 py-1 text-xs text-alert underline" @click="remove">Remove</button>
                </div>
            </div>
        </div>
        <p v-if="help" :id="`${id}-h`" class="mt-1 text-xs text-ink-muted">{{ help }}</p>
        <p v-if="error" :id="`${id}-e`" class="field-error" role="alert">{{ error }}</p>

        <MediaPicker v-model:open="picker" :category="category" :start-tab="startTab" :title="label" @select="pick" />
        <MediaDetailsDialog v-if="item" v-model:open="details" :item="item" @updated="updated" />
        <dialog ref="preview" class="m-auto max-w-[94vw] border border-rule bg-white p-3 backdrop:bg-ink/70" :aria-label="`Preview: ${item?.title ?? 'image'}`">
            <img v-if="item?.preview" :src="item.preview" :alt="item.alt ?? ''" class="max-h-[80vh] w-auto" />
            <form method="dialog" class="mt-2 text-right"><button class="btn btn-ghost px-3 py-1">Close preview</button></form>
        </dialog>
    </div>
</template>
