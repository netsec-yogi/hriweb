<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import PageHeader from '@/Components/Site/PageHeader.vue';
import Pagination from '@/Components/Site/Pagination.vue';
import type { Paginated, Seo } from '@/types';

interface Pub { id: number; title: string; journal: string | null; year: number | null; url: string | null; arxiv: string | null; doi: string | null; kind: string; others: string | null; authors: { name: string; url: string }[] }
const props = defineProps<{ discipline: { slug: string; name: string }; publications: Paginated<Pub>; years: number[]; kinds: Record<string, string>; filters: { year: number | null; kind: string | null; q: string }; seo: Seo }>();
const f = reactive({ year: props.filters.year ?? '', kind: props.filters.kind ?? '', q: props.filters.q ?? '' });
const apply = () => router.get(window.location.pathname, Object.fromEntries(Object.entries(f).filter(([, v]) => v !== '')), { preserveState: true });
</script>

<template>
    <PageHeader :title="`Publications in ${discipline.name}`" eyebrow="Research output" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <form class="mb-8 grid gap-4 border border-rule bg-white p-5 md:grid-cols-4" role="search" aria-label="Filter publications" @submit.prevent="apply">
            <div class="md:col-span-2"><label for="pq" class="field-label">Title or author</label><input id="pq" v-model="f.q" type="search" class="field" /></div>
            <div><label for="py" class="field-label">Year</label>
                <select id="py" v-model="f.year" class="field"><option value="">All years</option><option v-for="y in years" :key="y" :value="y">{{ y }}</option></select></div>
            <div><label for="pk" class="field-label">Type</label>
                <select id="pk" v-model="f.kind" class="field"><option value="">All</option><option v-for="(l, k) in kinds" :key="k" :value="k">{{ l }}</option></select></div>
            <div class="md:col-span-4"><button class="btn btn-primary" type="submit">Apply filters</button></div>
        </form>
        <p class="mb-4 text-sm text-ink-muted" role="status">{{ publications.total }} publications</p>
        <ol class="divide-y divide-rule border-y border-rule">
            <li v-for="p in publications.data" :key="p.id" class="py-5">
                <p class="font-serif text-lg leading-snug">
                    <a v-if="p.url" :href="p.url" class="link" rel="noopener noreferrer" target="_blank">{{ p.title }}</a><template v-else>{{ p.title }}</template>
                </p>
                <p class="mt-1 text-sm text-ink-soft">
                    <template v-for="(a, i) in p.authors" :key="a.url"><a :href="a.url" class="link">{{ a.name }}</a><template v-if="i < p.authors.length - 1">, </template></template>
                    <template v-if="p.others">{{ p.authors.length ? '; ' : '' }}{{ p.others }}</template>
                </p>
                <p class="mt-1 text-sm text-ink-muted">
                    {{ [p.journal, p.year].filter(Boolean).join(', ') }} · {{ p.kind }}
                    <a v-if="p.arxiv" :href="`https://arxiv.org/abs/${p.arxiv}`" class="ml-2 text-gold underline" rel="noopener noreferrer" target="_blank">arXiv:{{ p.arxiv }}</a>
                    <a v-if="p.doi" :href="`https://doi.org/${p.doi}`" class="ml-2 text-gold underline" rel="noopener noreferrer" target="_blank">DOI</a>
                </p>
            </li>
        </ol>
        <Pagination :links="publications.links" />
    </div>
</template>
