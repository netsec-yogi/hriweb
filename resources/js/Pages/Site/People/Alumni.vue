<script setup lang="ts">
import PageHeader from '@/Components/Site/PageHeader.vue';
import type { Seo } from '@/types';
defineProps<{ discipline: { slug: string; name: string }; groups: Record<string, { name: string; designation: string; period: string }[]>; seo: Seo }>();
</script>

<template>
    <PageHeader title="Alumni & Past Members" :eyebrow="discipline.name" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <section v-for="(list, g) in groups" :key="g" class="mb-10" :aria-labelledby="`g-${g}`">
            <h2 :id="`g-${g}`" class="mb-3 border-b border-ink pb-2 font-serif text-2xl">{{ g }}</h2>
            <ul class="grid gap-x-8 gap-y-2 sm:grid-cols-2 lg:grid-cols-3">
                <li v-for="(p, i) in list" :key="i"><span class="font-medium">{{ p.name }}</span> <span class="text-sm text-ink-muted">{{ p.designation }}<template v-if="p.period">, {{ p.period }}</template></span></li>
            </ul>
        </section>
        <p v-if="!Object.keys(groups).length" class="text-ink-muted">The alumni list is being compiled.</p>
    </div>
</template>
