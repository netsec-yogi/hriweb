<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import Pagination from '@/Components/Site/Pagination.vue';
import type { Paginated, SharedProps } from '@/types';

const props = defineProps<{
    resource: { key: string; label: string; singular: string; columns: string[]; workflow: boolean; can: { edit: boolean; delete: boolean } };
    rows: Paginated<Record<string, any>>; filters: { q?: string; status?: string };
}>();
const base = `${usePage<SharedProps>().props.admin!.prefix}/content/${props.resource.key}`;
const q = ref(props.filters.q ?? '');
const status = ref(props.filters.status ?? '');
const search = () => router.get(base, { q: q.value || undefined, status: status.value || undefined }, { preserveState: true });
const head = (c: string) => c.replace(/_/g, ' ').replace(/\b\w/g, (m) => m.toUpperCase());
const statuses = { draft: 'Draft', submitted: 'Submitted', under_review: 'Under review', approved: 'Approved', published: 'Published', archived: 'Archived' };
const badge: Record<string, string> = { draft: 'bg-paper-deep', submitted: 'bg-[#fff4d6]', under_review: 'bg-[#fff4d6]', approved: 'bg-sky-wash', published: 'bg-[#e2f0e4]', archived: 'bg-[#eee]' };
</script>

<template>
    <Head :title="`${resource.label} · HRI Admin`" />
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="font-serif text-3xl">{{ resource.label }}</h1>
        <Link v-if="resource.can.edit" :href="`${base}/create`" class="btn btn-primary">New {{ resource.singular.toLowerCase() }}</Link>
    </div>
    <form role="search" class="mt-6 flex flex-wrap items-end gap-3" @submit.prevent="search">
        <div><label for="rq" class="field-label">Search</label><input id="rq" v-model="q" type="search" class="field w-72" /></div>
        <div v-if="resource.workflow"><label for="rs" class="field-label">Status</label>
            <select id="rs" v-model="status" class="field"><option value="">Any</option><option v-for="(l, k) in statuses" :key="k" :value="k">{{ l }}</option></select></div>
        <button class="btn btn-ghost" type="submit">Filter</button>
    </form>
    <div class="mt-6 overflow-x-auto border border-rule bg-white">
        <table class="w-full text-left text-sm">
            <caption class="sr-only">{{ resource.label }}, {{ rows.total }} records</caption>
            <thead class="bg-paper-deep"><tr><th v-for="c in resource.columns" :key="c" scope="col" class="p-3 font-semibold">{{ head(c) }}</th></tr></thead>
            <tbody class="divide-y divide-rule">
                <tr v-for="r in rows.data" :key="r.id" class="hover:bg-paper">
                    <td v-for="(c, i) in resource.columns" :key="c" class="p-3">
                        <Link v-if="i === 0" :href="`${base}/${r.id}`" class="link font-medium">{{ r[c] || '(untitled)' }}</Link>
                        <span v-else-if="c === 'status'" class="px-2 py-0.5 text-xs font-semibold" :class="badge[r[c]]">{{ statuses[r[c] as keyof typeof statuses] ?? r[c] }}</span>
                        <template v-else>{{ r[c] }}</template>
                    </td>
                </tr>
                <tr v-if="!rows.data.length"><td :colspan="resource.columns.length" class="p-6 text-ink-muted">No records.</td></tr>
            </tbody>
        </table>
    </div>
    <Pagination :links="rows.links" />
</template>
