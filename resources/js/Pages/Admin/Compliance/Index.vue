<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import type { SharedProps } from '@/types';
import { date, tag, tone, when } from './labels';

interface Row {
    id: number; key: string; name: string; short_name: string; version: string | null; category: string; applicability: string; compliance_status: string;
    certification_status: string; expired: boolean; expires_on: string | null; show_in_footer: boolean; show_on_page: boolean; display_order: number;
    unpublished: boolean; published: boolean; mode: string; requirements: number; open: number; done: number; last_verified_on: string | null;
}
const props = defineProps<{
    stats: Record<string, number>;
    standards: Row[];
    checks: { key: string; label: string; status: string | null; summary: string | null; at: string | null }[];
    options: { categories: Record<string, string>; applicability: Record<string, string>; compliance: Record<string, string>; certification: Record<string, string> };
    can: Record<string, boolean>;
}>();
const p = usePage<SharedProps>().props.admin!.prefix;
const category = ref('');
const status = ref('');
const order = ref<Row[]>([...props.standards]);
const reordered = ref(false);
const rows = computed(() => order.value.filter((s) => (!category.value || s.category === category.value)
    && (!status.value || s.compliance_status === status.value || s.certification_status === status.value)));
const move = (r: Row, d: -1 | 1) => {
    const i = order.value.indexOf(r);
    const j = i + d;
    if (j < 0 || j >= order.value.length) return;
    [order.value[i], order.value[j]] = [order.value[j], order.value[i]];
    reordered.value = true;
    announce.value = `${r.short_name} moved to position ${j + 1} of ${order.value.length}.`;
};
const announce = ref('');
const saveOrder = () => router.post(`${p}/compliance/standards/reorder`, { ids: order.value.map((r) => r.id) }, { preserveScroll: true, onSuccess: () => (reordered.value = false) });
const runChecks = () => router.post(`${p}/compliance/checks/run`, {}, { preserveScroll: true });

const tiles = computed(() => [
    { label: 'Applicable standards', n: props.stats.applicable },
    { label: 'Compliant (internally verified)', n: props.stats.compliant, good: true },
    { label: 'Formal certifications / assessments', n: props.stats.certified, good: true },
    { label: 'Assessments in progress', n: props.stats.in_assessment },
    { label: 'Not yet verified', n: props.stats.not_verified },
    { label: 'Open mandatory requirements', n: props.stats.pending_requirements, bad: props.stats.pending_requirements > 0 },
    { label: 'Expired certificates', n: props.stats.expired, bad: props.stats.expired > 0 },
    { label: 'Expiring within 90 days', n: props.stats.expiring, bad: props.stats.expiring > 0 },
    { label: 'Open findings & corrective actions', n: props.stats.open_actions, bad: props.stats.overdue_actions > 0, note: props.stats.overdue_actions ? `${props.stats.overdue_actions} overdue` : '' },
    { label: 'Unpublished changes', n: props.stats.unpublished },
]);
</script>

<template>
    <Head title="Compliance & certifications · HRI Admin" />
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-serif text-3xl">Website compliance &amp; certifications</h1>
            <p class="mt-2 max-w-3xl text-sm text-ink-muted">
                The standards register drives the “Standards &amp; Compliance” footer and the public
                <a href="/website-compliance/" target="_blank" class="link">website compliance page</a>.
                “Compliant with” means HRI has implemented and internally verified a standard. “Certified” is recorded only with a certificate issued by the authorised body.
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <Link v-if="can.evidence" :href="`${p}/compliance/evidence`" class="btn btn-ghost">Evidence library</Link>
            <Link v-if="can.records" :href="`${p}/content/compliance`" class="btn btn-ghost">Findings &amp; actions</Link>
            <Link v-if="can.manage" :href="`${p}/compliance/standards/create`" class="btn btn-primary">Add standard</Link>
        </div>
    </div>

    <dl class="mt-6 grid grid-cols-2 gap-px border border-rule bg-rule sm:grid-cols-3 lg:grid-cols-5">
        <div v-for="t in tiles" :key="t.label" class="bg-white p-4">
            <dt class="text-xs uppercase tracking-wider text-ink-muted">{{ t.label }}</dt>
            <dd class="font-serif text-3xl" :class="t.bad ? 'text-alert' : t.good && t.n ? 'text-success' : ''">{{ t.n }}<span v-if="t.note" class="ml-2 font-sans text-xs text-alert">{{ t.note }}</span></dd>
        </div>
    </dl>

    <section class="card mt-8 p-5" aria-labelledby="auto">
        <div class="flex flex-wrap items-baseline justify-between gap-3">
            <h2 id="auto" class="font-serif text-xl">Automated checks</h2>
            <div class="flex gap-3 text-sm">
                <Link :href="`${p}/compliance/checks`" class="link">Details and history</Link>
                <button v-if="can.manage" type="button" class="link" @click="runChecks">Run now</button>
            </div>
        </div>
        <p class="mt-1 text-sm text-ink-muted"><strong>Monitoring indicators only.</strong> Automated results are not a formal or independent assessment and never change a standard's status.</p>
        <ul class="mt-3 grid gap-2 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <li v-for="c in checks" :key="c.key" class="flex items-start gap-2">
                <span :class="[tag, tone[c.status ?? 'skip']]" class="w-12 shrink-0 text-center uppercase">{{ c.status ?? 'n/a' }}</span>
                <span><span class="font-medium">{{ c.label }}</span><br /><span class="text-ink-muted">{{ c.summary ?? 'Not run yet.' }}</span></span>
            </li>
        </ul>
    </section>

    <section class="mt-8" aria-labelledby="reg">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 id="reg" class="font-serif text-2xl">Standards register</h2>
            <div class="flex flex-wrap items-end gap-2">
                <div><label for="fc" class="field-label">Category</label>
                    <select id="fc" v-model="category" class="field"><option value="">All</option><option v-for="(l, k) in options.categories" :key="k" :value="k">{{ l }}</option></select></div>
                <div><label for="fs" class="field-label">Status</label>
                    <select id="fs" v-model="status" class="field"><option value="">All</option>
                        <option v-for="(l, k) in options.compliance" :key="k" :value="k">{{ l }}</option>
                        <option v-for="(l, k) in options.certification" :key="'c' + k" :value="k">{{ l }}</option></select></div>
                <button v-if="reordered && can.display" type="button" class="btn btn-primary" @click="saveOrder">Save order</button>
            </div>
        </div>
        <p class="sr-only" aria-live="polite">{{ announce }}</p>
        <div class="mt-3 overflow-x-auto border border-rule bg-white">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Standards register, in public display order</caption>
                <thead class="bg-paper text-xs uppercase tracking-wider text-ink-muted">
                    <tr><th scope="col" class="p-3">Standard</th><th scope="col" class="p-3">Applicability</th><th scope="col" class="p-3">Compliance</th>
                        <th scope="col" class="p-3">Certification</th><th scope="col" class="p-3">Requirements</th><th scope="col" class="p-3">Public</th>
                        <th v-if="can.display" scope="col" class="p-3"><span class="sr-only">Order</span></th></tr>
                </thead>
                <tbody class="divide-y divide-rule">
                    <tr v-for="s in rows" :key="s.id">
                        <th scope="row" class="p-3 font-normal">
                            <Link :href="`${p}/compliance/standards/${s.id}`" class="link font-medium">{{ s.short_name }}</Link>
                            <span class="block text-xs text-ink-muted">{{ options.categories[s.category] }}<template v-if="s.version"> · {{ s.version }}</template></span>
                        </th>
                        <td class="p-3">{{ options.applicability[s.applicability] }}</td>
                        <td class="p-3"><span :class="[tag, tone[s.compliance_status]]">{{ options.compliance[s.compliance_status] }}</span>
                            <span v-if="s.last_verified_on" class="block text-xs text-ink-muted">Verified {{ date(s.last_verified_on) }}</span></td>
                        <td class="p-3"><span :class="[tag, tone[s.expired ? 'expired' : s.certification_status]]">{{ s.expired ? 'Expired' : options.certification[s.certification_status] }}</span>
                            <span v-if="s.expires_on" class="block text-xs text-ink-muted">Valid to {{ date(s.expires_on) }}</span></td>
                        <td class="p-3">
                            {{ s.done }} / {{ s.requirements }} met
                            <span v-if="s.open" class="block text-xs text-alert">{{ s.open }} mandatory open</span>
                        </td>
                        <td class="p-3 text-xs">
                            <span v-if="s.show_in_footer">Footer · </span><span v-if="s.show_on_page">Page</span><span v-if="!s.show_in_footer && !s.show_on_page">Hidden</span>
                            <span class="block" :class="s.unpublished ? 'font-medium text-[#6b4e00]' : 'text-ink-muted'">{{ !s.published ? 'Not published' : s.unpublished ? 'Unpublished changes' : 'Published' }} ({{ s.mode }})</span>
                        </td>
                        <td v-if="can.display" class="whitespace-nowrap p-3">
                            <template v-if="!category && !status">
                                <button type="button" class="btn btn-ghost !px-2 !py-1" :aria-label="`Move ${s.short_name} up`" @click="move(s, -1)">↑</button>
                                <button type="button" class="btn btn-ghost ml-1 !px-2 !py-1" :aria-label="`Move ${s.short_name} down`" @click="move(s, 1)">↓</button>
                            </template>
                        </td>
                    </tr>
                    <tr v-if="!rows.length"><td colspan="7" class="p-4 text-ink-muted">No standards match.</td></tr>
                </tbody>
            </table>
        </div>
        <p class="mt-2 text-xs text-ink-muted">Last automated run: {{ when(checks.find((c) => c.at)?.at) }}</p>
    </section>
</template>
