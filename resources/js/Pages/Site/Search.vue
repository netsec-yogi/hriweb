<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import PageHeader from '@/Components/Site/PageHeader.vue';
import SmartLink from '@/Components/Site/SmartLink.vue';
import type { Seo } from '@/types';

interface R { title: string; url: string; meta: string | null; snippet: string | null }
const props = defineProps<{ q: string; type: string | null; types: Record<string, string>; results: Record<string, R[]>; seo: Seo }>();
const term = ref(props.q);
const go = (type?: string | null) => router.get('/search', { q: term.value, ...(type ? { type } : {}) }, { preserveState: true });
const total = () => Object.values(props.results).reduce((n, r) => n + r.length, 0);
</script>

<template>
    <PageHeader title="Search" eyebrow="HRI" :crumbs="seo.breadcrumbs">
        <form role="search" class="mt-6 flex max-w-2xl" @submit.prevent="go(type)">
            <label for="sq" class="sr-only">Search people, publications, seminars, pages and documents</label>
            <input id="sq" v-model="term" type="search" class="w-full border-0 bg-white px-4 py-3 text-ink" placeholder="e.g. modular forms, quantum entanglement, admission" autofocus />
            <button type="submit" class="btn btn-gold">Search</button>
        </form>
    </PageHeader>
    <div class="container-hri grid gap-10 py-10 lg:grid-cols-12">
        <nav aria-label="Filter results" class="lg:col-span-3">
            <ul class="space-y-1">
                <li><button type="button" class="w-full px-3 py-2 text-left text-sm" :class="!type ? 'bg-ink text-white' : 'hover:bg-paper-deep'" :aria-pressed="!type" @click="go(null)">All results</button></li>
                <li v-for="(label, k) in types" :key="k"><button type="button" class="w-full px-3 py-2 text-left text-sm" :class="type === k ? 'bg-ink text-white' : 'hover:bg-paper-deep'" :aria-pressed="type === k" @click="go(k)">{{ label }}</button></li>
            </ul>
        </nav>
        <div class="lg:col-span-9" aria-live="polite">
            <p v-if="q && !total()" class="text-ink-muted">No results for “{{ q }}”. Try fewer or different words.</p>
            <p v-else-if="!q" class="text-ink-muted">Enter at least two characters.</p>
            <section v-for="(list, k) in results" :key="k" class="mb-10" :aria-labelledby="`sr-${k}`">
                <h2 :id="`sr-${k}`" class="mb-2 border-b border-ink pb-2 font-serif text-2xl">{{ types[k] }} <span class="text-base text-ink-muted">({{ list.length }})</span></h2>
                <ul class="divide-y divide-rule">
                    <li v-for="(r, i) in list" :key="i" class="py-3">
                        <SmartLink :href="r.url" class="link font-serif text-lg">{{ r.title }}</SmartLink>
                        <p v-if="r.meta" class="text-sm text-ink-muted">{{ r.meta }}</p>
                        <p v-if="r.snippet" class="mt-1 line-clamp-2 text-sm text-ink-soft">{{ r.snippet }}</p>
                    </li>
                </ul>
                <button v-if="!type && list.length >= 8" type="button" class="link mt-2 text-sm" @click="go(k)">More {{ types[k].toLowerCase() }}</button>
            </section>
        </div>
    </div>
</template>
