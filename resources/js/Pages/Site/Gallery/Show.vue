<script setup lang="ts">
import { computed, ref } from 'vue';
import PageHeader from '@/Components/Site/PageHeader.vue';
import MediaImage from '@/Components/Site/MediaImage.vue';
import type { MediaImg, Seo } from '@/types';

const props = defineProps<{ gallery: { title: string; description: string | null; items: MediaImg[] }; seo: Seo }>();
const dlg = ref<HTMLDialogElement>();
const at = ref(0);
const current = computed(() => props.gallery.items[at.value]);
const show = (i: number) => { at.value = i; dlg.value?.showModal(); };
const step = (d: number) => (at.value = (at.value + d + props.gallery.items.length) % props.gallery.items.length);
</script>

<template>
    <PageHeader :title="gallery.title" eyebrow="Gallery" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <div v-if="gallery.description" class="prose-hri mb-8 max-w-3xl" v-html="gallery.description" />
        <ul class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-4">
            <li v-for="(m, i) in gallery.items" :key="i">
                <button type="button" class="block w-full text-left focus-visible:outline-offset-4" :aria-label="`Enlarge: ${m.alt || m.caption || `photo ${i + 1}`}`" @click="show(i)">
                    <MediaImage :media="m" cover sizes="(min-width: 1024px) 25vw, (min-width: 768px) 33vw, 50vw" img-class="aspect-[4/3] w-full object-cover" />
                </button>
                <p v-if="m.caption" class="mt-1 text-sm text-ink-muted">{{ m.caption }}</p>
            </li>
        </ul>
    </div>
    <dialog ref="dlg" class="m-auto max-w-[96vw] bg-ink p-0 text-white backdrop:bg-black/80" :aria-label="`${gallery.title}: photo ${at + 1} of ${gallery.items.length}`" @keydown.left="step(-1)" @keydown.right="step(1)">
        <div v-if="current" class="p-3">
            <MediaImage :media="current" sizes="96vw" img-class="max-h-[78vh] w-auto" />
            <p class="mt-2 text-sm">{{ current.caption }} <span v-if="current.credit" class="block text-xs text-[#c8cfdd]">{{ current.credit }}</span></p>
            <div class="mt-2 flex items-center gap-2 text-sm">
                <button type="button" class="border border-white/40 px-3 py-1" @click="step(-1)">← Previous</button>
                <span>{{ at + 1 }} / {{ gallery.items.length }}</span>
                <button type="button" class="border border-white/40 px-3 py-1" @click="step(1)">Next →</button>
                <form method="dialog" class="ml-auto"><button class="border border-white/40 px-3 py-1">Close</button></form>
            </div>
        </div>
    </dialog>
</template>
