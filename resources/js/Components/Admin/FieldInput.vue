<script setup lang="ts">
import { computed, ref } from 'vue';
import MediaField from './MediaField.vue';
import GalleryField from './GalleryField.vue';
import MediaPicker from './MediaPicker.vue';
import type { MediaItem } from '@/types';

export interface FieldDef { type: string; label: string; help?: string; options?: Record<string, string>; required?: boolean; min?: number; max?: number; fields?: Record<string, FieldDef>; category?: string }
const props = defineProps<{ id: string; field: FieldDef; error?: string }>();
const model = defineModel<any>();
const preview = ref(false);
const describedBy = computed(() => [props.field.help && `${props.id}-help`, props.error && `${props.id}-err`].filter(Boolean).join(' ') || undefined);
const toLocal = (v: string | null) => (v ? v.slice(0, 16).replace(' ', 'T') : '');
const area = ref<HTMLTextAreaElement>();
const inserting = ref(false);
const esc = (s: string) => s.replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;');
/** Inserts a stable library reference; the public site renders it as a responsive <picture>. */
function insertImages(items: MediaItem[]) {
    const html = items.map((m) => `<img src="${m.embed}" alt="${esc(m.is_decorative ? '' : m.alt ?? '')}">`).join('\n');
    const el = area.value;
    const v = String(model.value ?? '');
    const at = el ? el.selectionStart : v.length;
    model.value = v.slice(0, at) + html + v.slice(el ? el.selectionEnd : at);
    preview.value = false;
}
</script>

<template>
    <div>
        <label v-if="!['boolean', 'image', 'gallery'].includes(field.type)" :for="id" class="field-label">{{ field.label }}<span v-if="field.required" class="text-alert" aria-hidden="true"> *</span></label>
        <input v-if="['text', 'url', 'email'].includes(field.type)" :id="id" v-model="model" :type="field.type === 'email' ? 'email' : 'text'" class="field" :aria-describedby="describedBy" :aria-invalid="!!error" :required="field.required" />
        <input v-else-if="field.type === 'number'" :id="id" v-model.number="model" type="number" :min="field.min" :max="field.max" class="field w-40" :aria-describedby="describedBy" />
        <input v-else-if="field.type === 'date'" :id="id" :value="model ? String(model).slice(0, 10) : ''" type="date" class="field w-56" :aria-describedby="describedBy" @input="model = ($event.target as HTMLInputElement).value || null" />
        <input v-else-if="field.type === 'datetime'" :id="id" :value="toLocal(model)" type="datetime-local" class="field w-64" :aria-describedby="describedBy" @input="model = ($event.target as HTMLInputElement).value || null" />
        <textarea v-else-if="field.type === 'textarea'" :id="id" v-model="model" rows="4" class="field" :aria-describedby="describedBy" />
        <select v-else-if="field.type === 'select'" :id="id" v-model="model" class="field" :aria-describedby="describedBy">
            <option v-if="!field.required" :value="null">—</option>
            <option v-for="(l, k) in field.options" :key="k" :value="k">{{ l }}</option>
        </select>
        <label v-else-if="field.type === 'boolean'" class="flex items-center gap-2 text-sm font-medium">
            <input :id="id" v-model="model" type="checkbox" class="h-4 w-4 accent-ink" /> {{ field.label }}
        </label>
        <MediaField v-else-if="field.type === 'image'" :id="id" v-model="model" :label="field.label" :required="field.required" :category="field.category" :help="field.help" :error="error" />
        <GalleryField v-else-if="field.type === 'gallery'" :id="id" v-model="model" :label="field.label" :category="field.category" :error="error" />
        <div v-else-if="field.type === 'html'">
            <div class="mb-1 flex gap-2 text-xs" role="tablist">
                <button type="button" role="tab" :aria-selected="!preview" class="px-2 py-1" :class="!preview ? 'bg-ink text-white' : 'bg-paper-deep'" @click="preview = false">HTML</button>
                <button type="button" role="tab" :aria-selected="preview" class="px-2 py-1" :class="preview ? 'bg-ink text-white' : 'bg-paper-deep'" @click="preview = true">Preview</button>
                <button type="button" class="ml-auto bg-paper-deep px-2 py-1" @click="inserting = true">Insert image…</button>
            </div>
            <MediaPicker v-model:open="inserting" multiple :title="`Insert image into ${field.label}`" @select="insertImages" />
            <textarea v-show="!preview" :id="id" ref="area" v-model="model" rows="12" class="field font-mono text-sm" :aria-describedby="describedBy" />
            <!-- Preview only; the server re-sanitises everything on save. -->
            <div v-show="preview" class="prose-hri max-h-96 overflow-auto border border-rule bg-white p-4 !text-base" v-html="model" />
            <p class="mt-1 text-xs text-ink-muted">Allowed: headings, paragraphs, lists, links, tables, emphasis, and images from the Media Library (use “Insert image…”). Scripts, styles and embedded code are removed automatically.</p>
        </div>
        <p v-if="field.help && field.type !== 'image'" :id="`${id}-help`" class="mt-1 text-xs text-ink-muted">{{ field.help }}</p>
        <p v-if="error && !['image', 'gallery'].includes(field.type)" :id="`${id}-err`" class="field-error" role="alert">{{ error }}</p>
    </div>
</template>
