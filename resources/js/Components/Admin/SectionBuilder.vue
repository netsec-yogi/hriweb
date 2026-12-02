<script setup lang="ts">
import { ref } from 'vue';
import FieldInput, { type FieldDef } from './FieldInput.vue';
import type { Section } from '@/types';

/** Ordered, structured page blocks. Reordering uses buttons (keyboard and screen-reader friendly), not drag-only. */
const props = defineProps<{ types: Record<string, { label: string; fields: Record<string, FieldDef> }>; errors: Record<string, string> }>();
const sections = defineModel<Section[]>({ required: true });
const adding = ref(Object.keys(props.types)[0]);
const announce = ref('');
const uid = () => Math.random().toString(36).slice(2, 12);

const emptyData = (fields: Record<string, FieldDef>) => Object.fromEntries(Object.entries(fields).map(([k, f]) => [k, ['repeater', 'gallery'].includes(f.type) ? [] : f.type === 'boolean' ? false : null]));
const add = () => {
    sections.value.push({ id: uid(), type: adding.value, visible: true, data: emptyData(props.types[adding.value].fields) });
    announce.value = `${props.types[adding.value].label} added at position ${sections.value.length}`;
};
const move = (i: number, d: number) => {
    const j = i + d;
    if (j < 0 || j >= sections.value.length) return;
    const s = [...sections.value];
    [s[i], s[j]] = [s[j], s[i]];
    sections.value = s;
    announce.value = `Moved to position ${j + 1}`;
};
const remove = (i: number) => {
    if (!confirm('Remove this section?')) return;
    sections.value.splice(i, 1);
    announce.value = 'Section removed';
};
const addRow = (s: Section, key: string, fields: Record<string, FieldDef>) => (s.data[key] = [...(s.data[key] ?? []), emptyData(fields)]);
const err = (i: number, path: string) => props.errors[`sections.${i}.data.${path}`];
/** First error nested under a field (e.g. one gallery item). */
const errPrefix = (i: number, path: string) => Object.entries(props.errors).find(([k]) => k.startsWith(`sections.${i}.data.${path}.`))?.[1];
</script>

<template>
    <div>
        <p class="sr-only" aria-live="polite">{{ announce }}</p>
        <ol class="space-y-4">
            <li v-for="(s, i) in sections" :key="s.id" class="border border-rule bg-white">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-rule bg-paper-deep px-4 py-2">
                    <p class="text-sm font-semibold">{{ i + 1 }}. {{ types[s.type]?.label ?? s.type }} <span v-if="!s.visible" class="ml-2 text-xs font-normal text-ink-muted">(hidden)</span></p>
                    <div class="flex gap-1 text-xs">
                        <label class="mr-2 flex items-center gap-1"><input v-model="s.visible" type="checkbox" class="accent-ink" /> Visible</label>
                        <button type="button" class="btn btn-ghost px-2 py-1" :disabled="i === 0" :aria-label="`Move section ${i + 1} up`" @click="move(i, -1)">↑</button>
                        <button type="button" class="btn btn-ghost px-2 py-1" :disabled="i === sections.length - 1" :aria-label="`Move section ${i + 1} down`" @click="move(i, 1)">↓</button>
                        <button type="button" class="btn btn-ghost px-2 py-1 text-alert" :aria-label="`Remove section ${i + 1}`" @click="remove(i)">Remove</button>
                    </div>
                </div>
                <div class="grid gap-4 p-4">
                    <template v-for="(f, key) in types[s.type]?.fields ?? {}" :key="key">
                        <fieldset v-if="f.type === 'repeater'" class="border border-dashed border-rule p-3">
                            <legend class="px-1 text-sm font-semibold">{{ f.label }}</legend>
                            <div v-for="(row, r) in s.data[key] ?? []" :key="r" class="mb-3 grid gap-3 border-b border-rule pb-3 md:grid-cols-2">
                                <FieldInput v-for="(sf, sk) in f.fields" :id="`s${s.id}-${key}-${r}-${sk}`" :key="sk" v-model="row[sk]" :field="sf" :error="err(i, `${key}.${r}.${sk}`)"
                                    :class="sf.type === 'image' ? 'md:col-span-2' : ''" />
                                <button type="button" class="justify-self-start text-xs text-alert underline" @click="s.data[key].splice(r, 1)">Remove item</button>
                            </div>
                            <button type="button" class="btn btn-ghost px-2 py-1 text-xs" @click="addRow(s, key as string, f.fields!)">+ Add item</button>
                        </fieldset>
                        <FieldInput v-else :id="`s${s.id}-${key}`" v-model="s.data[key]" :field="f" :error="err(i, key as string) ?? errPrefix(i, key as string)" />
                    </template>
                </div>
            </li>
        </ol>
        <div class="mt-4 flex items-end gap-2">
            <div><label for="add-section" class="field-label">Add a section</label>
                <select id="add-section" v-model="adding" class="field"><option v-for="(t, k) in types" :key="k" :value="k">{{ t.label }}</option></select></div>
            <button type="button" class="btn btn-ghost" @click="add">Add</button>
        </div>
    </div>
</template>
