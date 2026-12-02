<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { reactive } from 'vue';
import type { SharedProps } from '@/types';
interface Item { label: string; url: string; newTab: boolean; visible: boolean; children: Item[] }
const props = defineProps<{ menus: { id: number; key: string; label: string; items: Item[] }[] }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const state = reactive(props.menus.map((m) => ({ ...m, items: JSON.parse(JSON.stringify(m.items)) as Item[] })));
const blank = (): Item => ({ label: 'New link', url: '/', newTab: false, visible: true, children: [] });
const move = (list: Item[], i: number, d: number) => {
    const j = i + d;
    if (j >= 0 && j < list.length) [list[i], list[j]] = [list[j], list[i]];
};
const save = (m: (typeof state)[number]) => router.put(`${p}/menus/${m.id}`, { items: m.items as any }, { preserveScroll: true });
</script>

<template>
    <Head title="Menus · HRI Admin" />
    <h1 class="font-serif text-3xl">Navigation menus</h1>
    <p class="mt-2 max-w-3xl text-sm text-ink-soft">Up to three levels. Links may be site paths (/about/) or full web addresses. Moving or renaming a page? Add a redirect so old links keep working.</p>
    <section v-for="m in state" :key="m.id" class="card mt-6 p-5" :aria-labelledby="`m-${m.id}`">
        <div class="flex items-center justify-between"><h2 :id="`m-${m.id}`" class="font-serif text-xl">{{ m.label }}</h2><button class="btn btn-primary" type="button" @click="save(m)">Save menu</button></div>
        <ol class="mt-4 space-y-2">
            <li v-for="(it, i) in m.items" :key="i" class="border border-rule p-3">
                <div class="flex flex-wrap items-end gap-2">
                    <div><label class="field-label" :for="`l-${m.id}-${i}`">Label</label><input :id="`l-${m.id}-${i}`" v-model="it.label" class="field w-56" /></div>
                    <div class="grow"><label class="field-label" :for="`u-${m.id}-${i}`">Link</label><input :id="`u-${m.id}-${i}`" v-model="it.url" class="field" /></div>
                    <label class="flex items-center gap-1 text-xs"><input v-model="it.visible" type="checkbox" class="accent-ink" /> Visible</label>
                    <button type="button" class="btn btn-ghost px-2 py-1" :aria-label="`Move ${it.label} up`" @click="move(m.items, i, -1)">↑</button>
                    <button type="button" class="btn btn-ghost px-2 py-1" :aria-label="`Move ${it.label} down`" @click="move(m.items, i, 1)">↓</button>
                    <button type="button" class="btn btn-ghost px-2 py-1 text-alert" @click="m.items.splice(i, 1)">Remove</button>
                </div>
                <ol v-if="it.children.length" class="mt-2 ml-6 space-y-1 border-l border-rule pl-3">
                    <li v-for="(c, j) in it.children" :key="j" class="flex flex-wrap items-center gap-2">
                        <label class="sr-only" :for="`cl-${m.id}-${i}-${j}`">Label</label><input :id="`cl-${m.id}-${i}-${j}`" v-model="c.label" class="field w-52 py-1 text-sm" />
                        <label class="sr-only" :for="`cu-${m.id}-${i}-${j}`">Link</label><input :id="`cu-${m.id}-${i}-${j}`" v-model="c.url" class="field grow py-1 text-sm" />
                        <span v-if="c.children.length" class="text-xs text-ink-muted">+{{ c.children.length }} sub-links</span>
                        <button type="button" class="text-xs" :aria-label="`Move ${c.label} up`" @click="move(it.children, j, -1)">↑</button>
                        <button type="button" class="text-xs" :aria-label="`Move ${c.label} down`" @click="move(it.children, j, 1)">↓</button>
                        <button type="button" class="text-xs text-alert underline" @click="it.children.splice(j, 1)">Remove</button>
                    </li>
                </ol>
                <button type="button" class="mt-2 ml-6 text-xs underline" @click="it.children.push(blank())">+ Add sub-link</button>
            </li>
        </ol>
        <button type="button" class="btn btn-ghost mt-3" @click="m.items.push(blank())">+ Add top-level link</button>
    </section>
</template>
