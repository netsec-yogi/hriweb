<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PageHeader from '@/Components/Site/PageHeader.vue';
import type { MediaImg, Seo } from '@/types';
import MediaImage from '@/Components/Site/MediaImage.vue';

interface P { name: string; url: string; photo: MediaImg | null; designation: string; research: string | null; group: string | null; room: string | null; phone: string | null }
const props = defineProps<{ discipline: { slug: string; name: string }; group: { key: string; label: string }; people: P[]; groups: { label: string; url: string; current: boolean }[]; seo: Seo }>();
const filter = ref('');
const shown = computed(() => {
    const f = filter.value.trim().toLowerCase();
    return f ? props.people.filter((p) => (p.name + ' ' + (p.research ?? '')).toLowerCase().includes(f)) : props.people;
});
const initials = (n: string) => n.split(' ').filter(Boolean).map((w) => w[0]).slice(0, 2).join('');
</script>

<template>
    <PageHeader :title="group.label" :eyebrow="discipline.name" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <nav aria-label="People groups" class="-mx-1 mb-8 flex flex-wrap gap-2">
            <Link v-for="g in groups" :key="g.url" :href="g.url" :aria-current="g.current ? 'page' : undefined" class="border px-3 py-1.5 text-sm"
                :class="g.current ? 'border-ink bg-ink text-white' : 'border-rule bg-white text-ink hover:border-ink'">{{ g.label }}</Link>
        </nav>
        <div class="mb-6 max-w-md">
            <label for="people-filter" class="field-label">Filter by name or research area</label>
            <input id="people-filter" v-model="filter" type="search" class="field" />
        </div>
        <p class="sr-only" role="status" aria-live="polite">{{ shown.length }} people shown</p>
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li v-for="p in shown" :key="p.url" class="card group relative flex gap-4 p-5 hover:border-ink">
                <MediaImage v-if="p.photo" :media="{ ...p.photo, alt: '' }" sizes="80px" cover img-class="h-24 w-20 shrink-0 object-cover grayscale-[30%]" />
                <div v-else class="flex h-24 w-20 shrink-0 items-center justify-center bg-paper-deep font-serif text-2xl text-ink-muted" aria-hidden="true">{{ initials(p.name) }}</div>
                <div class="min-w-0">
                    <h2 class="font-serif text-lg leading-snug"><Link :href="p.url" class="after:absolute after:inset-0 group-hover:underline decoration-gold underline-offset-4">{{ p.name }}</Link></h2>
                    <p class="text-sm text-ink-muted">{{ p.designation }}</p>
                    <p v-if="p.research" class="mt-2 text-sm text-ink-soft">{{ p.research }}</p>
                </div>
            </li>
        </ul>
        <p v-if="!shown.length" class="text-ink-muted">No matching people.</p>
    </div>
</template>
