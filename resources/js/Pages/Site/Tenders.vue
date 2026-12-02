<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/Site/PageHeader.vue';
import Pagination from '@/Components/Site/Pagination.vue';
import { fmtDateTime } from '@/format';
import type { Paginated, Seo } from '@/types';
interface T { id: number; ref: string; category: string | null; description: string; file: string | null; deadline: string | null; extended: string | null; opening: string | null }
defineProps<{ tenders: Paginated<T>; archive: boolean; seo: Seo }>();
</script>

<template>
    <PageHeader title="Tenders" eyebrow="Procurement" :crumbs="seo.breadcrumbs" lead="Bids are also published on the Central Public Procurement Portal / GeM as applicable." />
    <div class="container-hri py-10">
        <nav aria-label="Tender listings" class="mb-6 flex gap-2">
            <Link href="/tenders/" :aria-current="!archive ? 'page' : undefined" class="border px-4 py-2 text-sm" :class="!archive ? 'border-ink bg-ink text-white' : 'border-rule bg-white'">Current</Link>
            <Link href="/tenders/?show=archive" :aria-current="archive ? 'page' : undefined" class="border px-4 py-2 text-sm" :class="archive ? 'border-ink bg-ink text-white' : 'border-rule bg-white'">Archive</Link>
        </nav>
        <div class="overflow-x-auto border border-rule bg-white">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">{{ archive ? 'Archived' : 'Current' }} tenders</caption>
                <thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Reference</th><th scope="col" class="p-3">Description</th><th scope="col" class="p-3">Submission deadline</th><th scope="col" class="p-3">Opening</th></tr></thead>
                <tbody class="divide-y divide-rule">
                    <tr v-for="t in tenders.data" :key="t.id" class="align-top">
                        <th scope="row" class="p-3 font-medium">{{ t.ref }}<div v-if="t.category" class="font-normal text-ink-muted">{{ t.category }}</div></th>
                        <td class="p-3"><div class="prose-hri !text-sm" v-html="t.description" /><a v-if="t.file" :href="t.file" class="link mt-2 inline-block">Tender document</a></td>
                        <td class="p-3 whitespace-nowrap">{{ fmtDateTime(t.deadline) }}<div v-if="t.extended" class="font-semibold text-alert">Extended: {{ fmtDateTime(t.extended) }}</div></td>
                        <td class="p-3 whitespace-nowrap">{{ fmtDateTime(t.opening) }}</td>
                    </tr>
                    <tr v-if="!tenders.data.length"><td colspan="4" class="p-6 text-ink-muted">No tenders.</td></tr>
                </tbody>
            </table>
        </div>
        <Pagination :links="tenders.links" />
    </div>
</template>
