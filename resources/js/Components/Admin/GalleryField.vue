<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import MediaPicker from './MediaPicker.vue';
import { useMediaMap } from './media-map';
import type { MediaItem, SharedProps } from '@/types';

/** Ordered list of library images with per-gallery captions. Reordering uses buttons (keyboard/screen-reader friendly). */
interface Item { media: number; caption?: string; alt?: string }
const props = defineProps<{ id: string; label: string; category?: string | null; error?: string }>();
const model = defineModel<Item[] | null>();
const prefix = usePage<SharedProps>().props.admin!.prefix;
const { map, ensure, put } = useMediaMap(prefix);
const picker = ref(false);
const tab = ref<'library' | 'upload'>('library');
const announce = ref('');
onMounted(() => ensure((model.value ?? []).map((i) => i.media)));

const list = () => (model.value ??= []);
function add(items: MediaItem[]) {
    put(items);
    const have = new Set(list().map((i) => i.media));
    items.filter((m) => !have.has(m.id)).forEach((m) => list().push({ media: m.id, caption: '' }));
    announce.value = `${items.length} image(s) added`;
}
function move(i: number, d: number) {
    const l = list(); const j = i + d;
    if (j < 0 || j >= l.length) return;
    [l[i], l[j]] = [l[j], l[i]];
    announce.value = `Moved to position ${j + 1} of ${l.length}`;
}
const open = (t: 'library' | 'upload') => { tab.value = t; picker.value = true; };
</script>

<template>
    <fieldset :id="id" class="border border-rule p-3">
        <legend class="px-1 text-sm font-semibold">{{ label }} <span class="font-normal text-ink-muted">({{ model?.length ?? 0 }})</span></legend>
        <p class="sr-only" aria-live="polite">{{ announce }}</p>
        <ol class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
            <li v-for="(it, i) in model ?? []" :key="it.media" class="flex gap-3 border border-rule bg-white p-2">
                <img :src="map[it.media]?.thumb ?? ''" :alt="map[it.media]?.alt ?? ''" class="h-20 w-20 shrink-0 bg-paper-deep object-cover" />
                <div class="min-w-0 grow">
                    <p class="truncate text-xs font-medium">{{ i + 1 }}. {{ map[it.media]?.title ?? 'Image' }}</p>
                    <label :for="`${id}-cap-${i}`" class="sr-only">Caption for image {{ i + 1 }}</label>
                    <input :id="`${id}-cap-${i}`" v-model="it.caption" class="field mt-1 py-1 text-xs" :placeholder="map[it.media]?.caption || 'Caption (optional)'" maxlength="500" />
                    <div class="mt-1 flex gap-1 text-xs">
                        <button type="button" class="btn btn-ghost px-2 py-0.5" :disabled="i === 0" :aria-label="`Move image ${i + 1} earlier`" @click="move(i, -1)">↑</button>
                        <button type="button" class="btn btn-ghost px-2 py-0.5" :disabled="i === (model?.length ?? 0) - 1" :aria-label="`Move image ${i + 1} later`" @click="move(i, 1)">↓</button>
                        <button type="button" class="ml-auto text-alert underline" @click="model!.splice(i, 1)">Remove</button>
                    </div>
                </div>
            </li>
        </ol>
        <div class="mt-3 flex flex-wrap gap-2">
            <button type="button" class="btn btn-ghost px-3 py-1 text-sm" @click="open('upload')">Upload images</button>
            <button type="button" class="btn btn-ghost px-3 py-1 text-sm" @click="open('library')">Add from Media Library</button>
        </div>
        <p v-if="error" class="field-error" role="alert">{{ error }}</p>
        <MediaPicker v-model:open="picker" multiple :category="category" :start-tab="tab" :title="`${label}: add images`" @select="add" />
    </fieldset>
</template>
