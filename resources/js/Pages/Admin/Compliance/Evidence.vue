<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { reactive, ref } from 'vue';
import EvidenceUpload from '@/Components/Admin/EvidenceUpload.vue';
import Pagination from '@/Components/Site/Pagination.vue';
import type { Paginated, SharedProps } from '@/types';
import { date, when } from './labels';

interface Ev { id: number; kind: string; kind_label: string; title: string; version: number; current: boolean; size: number; sha256: string; scan: string; assessed_on: string | null; agency: string | null; officer: string | null; standard: string | null; uploaded_by: string | null; uploaded_at: string | null }
const props = defineProps<{ evidence: Paginated<Ev>; filters: Record<string, string>; kinds: Record<string, string>; standards: Record<string, string>; records: Record<string, string>; accept: string }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const f = reactive({ kind: props.filters.kind ?? '', standard: props.filters.standard ?? '', q: props.filters.q ?? '', all_versions: !!props.filters.all_versions });
const search = () => router.get(`${p}/compliance/evidence`, { ...f, all_versions: f.all_versions ? 1 : undefined }, { preserveState: true, replace: true });
const newVersionOf = ref<Ev | null>(null);
const newVersion = (e: Ev) => { newVersionOf.value = e; document.getElementById('up')?.scrollIntoView({ behavior: 'smooth' }); };
const fmtSize = (n: number) => (n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.ceil(n / 1024) + ' KB');
</script>

<template>
    <Head title="Compliance evidence · HRI Admin" />
    <p class="text-sm"><Link :href="`${p}/compliance`" class="link">← Compliance &amp; certifications</Link></p>
    <h1 class="mt-2 font-serif text-3xl">Evidence library</h1>
    <p class="mt-2 max-w-3xl text-sm text-ink-muted">Assessment, audit, VAPT and penetration-test reports, certificates, checklists and corrective-action records.
        Files are confidential: they are stored outside the website, never shown publicly (except a certificate an administrator explicitly publishes), and every download is logged.</p>

    <section class="card mt-6 p-5" aria-labelledby="up">
        <h2 id="up" class="font-serif text-xl">{{ newVersionOf ? 'Upload a new version' : 'Upload evidence' }}</h2>
        <div class="mt-3"><EvidenceUpload :kinds="kinds" :standards="standards" :records="records" :supersedes="newVersionOf" :accept="accept" @done="newVersionOf = null" /></div>
        <button v-if="newVersionOf" type="button" class="link mt-2 text-sm" @click="newVersionOf = null">Cancel new version</button>
    </section>

    <form class="mt-8 flex flex-wrap items-end gap-3" role="search" @submit.prevent="search">
        <div><label for="q" class="field-label">Search title</label><input id="q" v-model="f.q" type="search" class="field" /></div>
        <div><label for="k" class="field-label">Type</label><select id="k" v-model="f.kind" class="field"><option value="">All</option><option v-for="(l, k) in kinds" :key="k" :value="k">{{ l }}</option></select></div>
        <div><label for="s" class="field-label">Standard</label><select id="s" v-model="f.standard" class="field"><option value="">All</option><option v-for="(l, k) in standards" :key="k" :value="k">{{ l }}</option></select></div>
        <label class="inline-flex items-center gap-2 pb-2 text-sm"><input v-model="f.all_versions" type="checkbox" /> Include superseded versions</label>
        <button class="btn btn-ghost">Filter</button>
    </form>
    <div class="mt-3 overflow-x-auto border border-rule bg-white">
        <table class="w-full text-left text-sm">
            <caption class="sr-only">Evidence files</caption>
            <thead class="bg-paper text-xs uppercase tracking-wider text-ink-muted"><tr><th scope="col" class="p-3">Document</th><th scope="col" class="p-3">Type</th><th scope="col" class="p-3">Standard</th><th scope="col" class="p-3">Date / agency / officer</th><th scope="col" class="p-3">Uploaded</th><th scope="col" class="p-3"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody class="divide-y divide-rule align-top">
                <tr v-for="e in evidence.data" :key="e.id" :class="!e.current && 'opacity-70'">
                    <th scope="row" class="p-3 font-normal"><a :href="`${p}/compliance/evidence/${e.id}/download`" class="link font-medium">{{ e.title }}</a>
                        <span class="block text-xs text-ink-muted">v{{ e.version }}{{ e.current ? '' : ' (superseded)' }} · {{ fmtSize(e.size) }} · scan: {{ e.scan }}</span></th>
                    <td class="p-3">{{ e.kind_label }}</td>
                    <td class="p-3">{{ e.standard ?? '—' }}</td>
                    <td class="p-3 text-xs">{{ date(e.assessed_on) }}<br />{{ e.agency ?? '' }}<br />{{ e.officer ?? '' }}</td>
                    <td class="p-3 text-xs">{{ when(e.uploaded_at) }}<br />{{ e.uploaded_by }}</td>
                    <td class="p-3 text-xs"><button v-if="e.current" type="button" class="link" @click="newVersion(e)">New version</button></td>
                </tr>
                <tr v-if="!evidence.data.length"><td colspan="6" class="p-4 text-ink-muted">No evidence matches.</td></tr>
            </tbody>
        </table>
    </div>
    <Pagination :links="evidence.links" class="mt-4" />
</template>
