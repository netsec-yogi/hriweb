<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import type { SharedProps } from '@/types';
import { tag, tone, when } from './labels';

defineProps<{
    labels: Record<string, string>;
    results: { check: string; status: string; summary: string; details: any; target: string | null; created_at: string }[];
    runs: { id: string; at: string; fail: number; warn: number }[];
}>();
const p = usePage<SharedProps>().props.admin!.prefix;
const run = () => router.post(`${p}/compliance/checks/run`, {}, { preserveScroll: true });
</script>

<template>
    <Head title="Automated compliance checks · HRI Admin" />
    <p class="text-sm"><Link :href="`${p}/compliance`" class="link">← Compliance &amp; certifications</Link></p>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-3">
        <h1 class="font-serif text-3xl">Automated compliance checks</h1>
        <button type="button" class="btn btn-primary" @click="run">Run checks now</button>
    </div>
    <p class="mt-2 max-w-3xl rounded-sm border-l-4 border-gold bg-paper p-3 text-sm">
        These checks run every night at 02:30 IST against the live website. They detect common, machine-testable problems only.
        They are <strong>monitoring indicators, not a formal or independent assessment</strong>, and they never change a standard's compliance or certification status.
        WCAG conformance in particular needs manual testing with keyboard and screen readers.
    </p>
    <p v-if="results.length" class="mt-4 text-sm text-ink-muted">Latest run: {{ when(results[0].created_at) }} against {{ results[0].target }}</p>
    <ul class="mt-4 space-y-3">
        <li v-for="r in results" :key="r.check" class="card p-4">
            <div class="flex flex-wrap items-start gap-3">
                <span :class="[tag, tone[r.status]]" class="w-12 text-center uppercase">{{ r.status }}</span>
                <div class="min-w-0 grow">
                    <h2 class="font-medium">{{ labels[r.check] ?? r.check }}</h2>
                    <p class="text-sm">{{ r.summary }}</p>
                    <details v-if="r.details && Object.values(r.details).some((v) => Array.isArray(v) ? v.length : v)" class="mt-2 text-xs">
                        <summary class="cursor-pointer">Details</summary>
                        <pre class="mt-2 max-h-80 overflow-auto whitespace-pre-wrap bg-paper p-2">{{ JSON.stringify(r.details, null, 2) }}</pre>
                    </details>
                </div>
            </div>
        </li>
        <li v-if="!results.length" class="text-ink-muted">No checks have run yet. Select “Run checks now” or wait for the nightly run.</li>
    </ul>
    <section v-if="runs.length > 1" class="mt-8" aria-labelledby="hist">
        <h2 id="hist" class="font-serif text-xl">Recent runs</h2>
        <ul class="mt-2 text-sm"><li v-for="r in runs" :key="r.id">{{ when(r.at) }} — {{ r.fail }} failed, {{ r.warn }} warnings</li></ul>
    </section>
</template>
