<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import MediaField from '@/Components/Admin/MediaField.vue';
import EvidenceUpload from '@/Components/Admin/EvidenceUpload.vue';
import type { SharedProps } from '@/types';
import { date, tag, tone, when } from './labels';

type Dict = Record<string, string>;
interface Req { id: number; ref: string | null; title: string; obligation: string; condition_note: string | null; status: string; implementation: string | null; check_key: string | null; reviewed_at: string | null; reviewer: string | null }
interface Ev { id: number; kind: string; kind_label: string; title: string; version: number; current: boolean; size: number; sha256: string; scan: string; assessed_on: string | null; agency: string | null; officer: string | null; uploaded_by: string | null; uploaded_at: string | null }
const props = defineProps<{
    standard: Record<string, any> | null;
    requirements?: Req[];
    evidence?: Ev[];
    certificates?: { id: number; title: string; version: number; assessed_on: string | null; agency: string | null }[];
    records?: { id: number; category: string; title: string; status: string; severity: string | null; due_on: string | null; responsible_officer: string | null }[];
    history?: { id: number; event: string; user: string | null; ip: string | null; at: string; old: Record<string, any> | null; new: Record<string, any> | null }[];
    revisions?: { version: number; note: string; status: string; user: string | null; at: string }[];
    checks?: Record<string, { status: string; summary: string; at: string }>;
    options: { categories: Dict; applicability: Dict; compliance: Dict; certification: Dict; obligations: Dict; requirementStatuses: Dict; checks: Dict; evidenceKinds: Dict };
    can: Record<string, boolean>;
}>();
const p = usePage<SharedProps>().props.admin!.prefix;
const s = props.standard;
const isNew = !s;
const displayOnly = !props.can.manage && props.can.display;
const lock = (field: string) => !props.can.manage && !(props.can.display && ['short_name', 'description', 'display_order', 'show_in_footer', 'show_on_page', 'details_url'].includes(field));

// ── details ──
const form = useForm({
    key: '', name: s?.name ?? '', short_name: s?.short_name ?? '', issuing_authority: s?.issuing_authority ?? '', version: s?.version ?? '',
    category: s?.category ?? 'government', jurisdiction: s?.jurisdiction ?? 'india', applicability: s?.applicability ?? 'mandatory', applicability_note: s?.applicability_note ?? '',
    description: s?.description ?? '', compliance_status: s?.compliance_status ?? 'not_verified', effective_on: s?.effective_on ?? '', verification_url: s?.verification_url ?? '',
    details_url: s?.details_url ?? '', display_order: s?.display_order ?? 100, show_in_footer: s?.show_in_footer ?? false, show_on_page: s?.show_on_page ?? true,
    show_badge: s?.show_badge ?? false, badge_media_id: s?.badge_media_id ?? null, badge_authorisation: s?.badge_authorisation ?? '', certificate_public: s?.certificate_public ?? false,
    internal_remarks: s?.internal_remarks ?? '', publication_mode: s?.publication_mode ?? 'manual',
});
const save = () => {
    if (isNew) return form.post(`${p}/compliance/standards`);
    // Users with display rights only send the fields they may change.
    const data = displayOnly ? Object.fromEntries(['short_name', 'description', 'display_order', 'show_in_footer', 'show_on_page', 'details_url'].map((k) => [k, (form as any)[k]])) : form.data();
    form.transform(() => data).put(`${p}/compliance/standards/${s!.id}`, { preserveScroll: true });
};
const remove = () => window.confirm(`Remove “${s!.short_name}” from the register and the public website? The audit trail keeps a record.`)
    && router.delete(`${p}/compliance/standards/${s!.id}`);

// ── requirements ──
const reqFilter = ref<'all' | 'open' | 'unreviewed'>('all');
const reqs = computed(() => (props.requirements ?? []).filter((r) => reqFilter.value === 'all'
    || (reqFilter.value === 'open' && r.obligation !== 'recommended' && !['implemented', 'not_applicable'].includes(r.status))
    || (reqFilter.value === 'unreviewed' && !r.reviewed_at)));
const openCount = computed(() => (props.requirements ?? []).filter((r) => r.obligation !== 'recommended' && !['implemented', 'not_applicable'].includes(r.status)).length);
const editing = ref<number | null>(null);
const reqForm = useForm({ ref: '', title: '', obligation: 'mandatory', condition_note: '', status: 'not_assessed', implementation: '', check_key: '' as string | null });
const startEdit = (r: Req) => { editing.value = r.id; Object.assign(reqForm, { ...r, check_key: r.check_key ?? '' }); };
const saveReq = (r: Req) => reqForm.transform((d) => ({ ...d, check_key: d.check_key || null })).put(`${p}/compliance/requirements/${r.id}`, { preserveScroll: true, onSuccess: () => (editing.value = null) });
const quickStatus = (r: Req, status: string) => router.put(`${p}/compliance/requirements/${r.id}`, { status }, { preserveScroll: true });
const review = (r: Req) => router.post(`${p}/compliance/requirements/${r.id}/review`, {}, { preserveScroll: true });
const removeReq = (r: Req) => window.confirm(`Remove requirement “${r.ref ?? ''} ${r.title}”?`) && router.delete(`${p}/compliance/requirements/${r.id}`, { preserveScroll: true });
const newReq = useForm({ ref: '', title: '', obligation: 'mandatory', condition_note: '', status: 'not_assessed', implementation: '', check_key: null as string | null });
const addReq = () => newReq.post(`${p}/compliance/standards/${s!.id}/requirements`, { preserveScroll: true, onSuccess: () => newReq.reset() });

// ── verification / certification / publication ──
const verifyForm = useForm({ note: '' });
const verify = () => verifyForm.post(`${p}/compliance/standards/${s!.id}/verify`, { preserveScroll: true, onSuccess: () => verifyForm.reset() });
const certForm = useForm({
    certification_status: s?.certification_status ?? 'none', certificate_evidence_id: s?.certificate_evidence_id ?? null, certificate_reference: s?.certificate_reference ?? '',
    certifying_body: s?.certifying_body ?? '', certified_on: s?.certified_on ?? '', expires_on: s?.expires_on ?? '', approved_by: '', approval_reference: '', note: '', confirm: false,
});
const formal = computed(() => ['certified', 'assessed'].includes(certForm.certification_status));
const certify = () => certForm.post(`${p}/compliance/standards/${s!.id}/certify`, { preserveScroll: true, onSuccess: () => certForm.reset('approved_by', 'approval_reference', 'note', 'confirm') });
const publish = () => router.post(`${p}/compliance/standards/${s!.id}/publish`, {}, { preserveScroll: true });
const unpublish = () => window.confirm('Withdraw this record from the public website?') && router.post(`${p}/compliance/standards/${s!.id}/unpublish`, {}, { preserveScroll: true });
const publicLabel = (d: Record<string, any> | null) => {
    if (!d) return 'Not shown';
    const valid = ['certified', 'assessed'].includes(d.certification_status) && (!d.expires_on || new Date(d.expires_on) >= new Date(new Date().toDateString()));
    if (valid) return d.certification_status === 'certified' ? 'Certified by ' + (d.certifying_body ?? '…') : 'Assessed by ' + (d.certifying_body ?? '…');
    if (d.certification_status === 'assessment_in_progress') return 'Assessment in progress' + (d.compliance_status === 'compliant' ? ' (also listed as “Compliant with”)' : '');
    return d.compliance_status === 'compliant' ? 'Compliant with' : 'Listed on the compliance page only, as “' + props.options.compliance[d.compliance_status] + '”';
};

// ── evidence ──
const newVersionOf = ref<Ev | null>(null);
const uploadKind = ref<string | null>(null);
const showUpload = ref(false);
const fmtSize = (n: number) => (n > 1048576 ? (n / 1048576).toFixed(1) + ' MB' : Math.ceil(n / 1024) + ' KB');
const fmtVal = (v: unknown) => (v === null || v === undefined || v === '' ? '—' : typeof v === 'object' ? JSON.stringify(v) : String(v));
const sections = isNew ? [] : [['details', 'Details'], ['requirements', 'Requirements'], ['verification', 'Verification'], ['certification', 'Certification'],
    ['publication', 'Publication'], ['evidence', 'Evidence'], ['findings', 'Findings'], ['history', 'History']];
</script>

<template>
    <Head :title="`${s?.short_name ?? 'New standard'} · Compliance · HRI Admin`" />
    <p class="text-sm"><Link :href="`${p}/compliance`" class="link">← Compliance &amp; certifications</Link></p>
    <h1 class="mt-2 font-serif text-3xl">{{ s?.name ?? 'Add a standard' }}</h1>
    <div v-if="s" class="mt-2 flex flex-wrap gap-2 text-sm">
        <span :class="[tag, tone[s.compliance_status]]">{{ options.compliance[s.compliance_status] }}</span>
        <span :class="[tag, tone[s.expired ? 'expired' : s.certification_status]]">{{ s.expired ? 'Certificate expired' : options.certification[s.certification_status] }}</span>
        <span v-if="s.has_unpublished_changes" :class="[tag, tone.partial]">Unpublished changes</span>
    </div>
    <nav v-if="sections.length" aria-label="Sections of this record" class="mt-4 flex flex-wrap gap-x-4 gap-y-1 border-b border-rule pb-3 text-sm">
        <a v-for="[id, l] in sections" :key="id" :href="`#${id}`" class="link">{{ l }}</a>
    </nav>

    <!-- Details -->
    <form id="details" class="card mt-6 scroll-mt-24 p-5" aria-labelledby="h-details" @submit.prevent="save">
        <h2 id="h-details" class="font-serif text-xl">Details</h2>
        <p v-if="displayOnly" class="mt-1 text-sm text-ink-muted">You can change the public wording, order and visibility. Other fields are managed by the Compliance Administrator.</p>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div v-if="isNew"><label for="key" class="field-label">Key (permanent, used in links)</label>
                <input id="key" v-model="form.key" class="field" required pattern="[a-z0-9][a-z0-9\-]*" maxlength="64" aria-describedby="key-h" :aria-invalid="!!form.errors.key" />
                <p id="key-h" class="mt-1 text-xs text-ink-muted">Lower-case letters, digits and hyphens, e.g. <code>iso-27001</code>.</p>
                <p v-if="form.errors.key" class="field-error" role="alert">{{ form.errors.key }}</p></div>
            <div><label for="name" class="field-label">Standard or certification name</label><input id="name" v-model="form.name" class="field" required maxlength="255" :disabled="lock('name')" />
                <p v-if="form.errors.name" class="field-error" role="alert">{{ form.errors.name }}</p></div>
            <div><label for="short" class="field-label">Display name (footer)</label><input id="short" v-model="form.short_name" class="field" required maxlength="120" :disabled="lock('short_name')" />
                <p v-if="form.errors.short_name" class="field-error" role="alert">{{ form.errors.short_name }}</p></div>
            <div><label for="auth" class="field-label">Issuing authority / standards organisation</label><input id="auth" v-model="form.issuing_authority" class="field" maxlength="255" :disabled="lock('issuing_authority')" /></div>
            <div><label for="ver" class="field-label">Version</label><input id="ver" v-model="form.version" class="field" maxlength="120" :disabled="lock('version')" /></div>
            <div><label for="cat" class="field-label">Compliance category</label>
                <select id="cat" v-model="form.category" class="field" :disabled="lock('category')"><option v-for="(l, k) in options.categories" :key="k" :value="k">{{ l }}</option></select></div>
            <div><label for="app" class="field-label">Applicability to HRI</label>
                <select id="app" v-model="form.applicability" class="field" :disabled="lock('applicability')"><option v-for="(l, k) in options.applicability" :key="k" :value="k">{{ l }}</option></select></div>
            <div><label for="jur" class="field-label">Jurisdiction</label>
                <select id="jur" v-model="form.jurisdiction" class="field" :disabled="lock('jurisdiction')"><option value="india">Government of India</option><option value="international">International</option></select></div>
            <div class="md:col-span-2"><label for="appn" class="field-label">Why it applies (internal)</label><textarea id="appn" v-model="form.applicability_note" rows="2" class="field" maxlength="2000" :disabled="lock('applicability_note')" /></div>
            <div class="md:col-span-2"><label for="desc" class="field-label">Public description</label><textarea id="desc" v-model="form.description" rows="3" class="field" maxlength="2000" :disabled="lock('description')" /></div>
            <div v-if="!isNew"><label for="cs" class="field-label">Compliance status</label>
                <select id="cs" v-model="form.compliance_status" class="field" :disabled="lock('compliance_status')" aria-describedby="cs-h">
                    <option value="not_verified">{{ options.compliance.not_verified }}</option><option value="in_progress">{{ options.compliance.in_progress }}</option>
                    <option value="compliant" disabled>{{ options.compliance.compliant }} — use “Record internal verification”</option></select>
                <p id="cs-h" class="mt-1 text-xs text-ink-muted">You can downgrade a standard here at any time. Upgrading to “Compliant” needs the verification procedure below.</p>
                <p v-if="form.errors.compliance_status" class="field-error" role="alert">{{ form.errors.compliance_status }}</p></div>
            <div><label for="eff" class="field-label">Effective date</label><input id="eff" v-model="form.effective_on" type="date" class="field" :disabled="lock('effective_on')" /></div>
            <div><label for="vurl" class="field-label">Verification URL (issuer's register)</label><input id="vurl" v-model="form.verification_url" type="url" class="field" placeholder="https://" :disabled="lock('verification_url')" />
                <p v-if="form.errors.verification_url" class="field-error" role="alert">{{ form.errors.verification_url }}</p></div>
            <div><label for="durl" class="field-label">Link to more information</label><input id="durl" v-model="form.details_url" class="field" placeholder="/accessibility-statement/ or https://…" :disabled="lock('details_url')" />
                <p v-if="form.errors.details_url" class="field-error" role="alert">{{ form.errors.details_url }}</p></div>
            <div><label for="ord" class="field-label">Display order</label><input id="ord" v-model.number="form.display_order" type="number" min="0" class="field" :disabled="lock('display_order')" /></div>
            <fieldset class="md:col-span-2">
                <legend class="field-label">Public visibility</legend>
                <label class="mr-6 inline-flex items-center gap-2"><input v-model="form.show_in_footer" type="checkbox" :disabled="lock('show_in_footer')" /> Show in the footer</label>
                <label class="mr-6 inline-flex items-center gap-2"><input v-model="form.show_on_page" type="checkbox" :disabled="lock('show_on_page')" /> Show on the compliance page</label>
                <label class="inline-flex items-center gap-2"><input v-model="form.certificate_public" type="checkbox" :disabled="lock('certificate_public')" /> Offer the certificate PDF for public download</label>
                <p class="mt-1 text-xs text-ink-muted">The footer only ever lists a standard once it is verified or formally certified/assessed and published, whatever is ticked here.</p>
            </fieldset>
            <fieldset v-if="can.manage" class="md:col-span-2 border-t border-rule pt-4">
                <legend class="field-label">Certification mark / badge</legend>
                <label class="inline-flex items-center gap-2"><input v-model="form.show_badge" type="checkbox" /> Display the mark next to a valid certificate</label>
                <div class="mt-3 grid gap-4 md:grid-cols-2">
                    <MediaField id="badge" v-model="form.badge_media_id" label="Badge image (from the media library)" category="general" :error="form.errors.badge_media_id" />
                    <div><label for="bauth" class="field-label">Authorisation to use the mark</label><input id="bauth" v-model="form.badge_authorisation" class="field" maxlength="255" aria-describedby="bauth-h" />
                        <p id="bauth-h" class="mt-1 text-xs text-ink-muted">Required to display any logo or mark: letter, licence or terms reference from the issuing body. Upload the document as evidence of type “Authorisation”.</p>
                        <p v-if="form.errors.badge_authorisation" class="field-error" role="alert">{{ form.errors.badge_authorisation }}</p></div>
                </div>
            </fieldset>
            <div v-if="can.manage" class="md:col-span-2"><label for="rem" class="field-label">Internal administrative remarks (never public)</label><textarea id="rem" v-model="form.internal_remarks" rows="3" class="field" maxlength="5000" /></div>
            <fieldset v-if="can.publish" class="md:col-span-2">
                <legend class="field-label">Publication workflow</legend>
                <label class="mr-6 inline-flex items-center gap-2"><input v-model="form.publication_mode" type="radio" value="manual" /> Manual: changes go live when published</label>
                <label class="inline-flex items-center gap-2"><input v-model="form.publication_mode" type="radio" value="auto" /> Automatic: saved changes go live immediately</label>
                <p v-if="form.errors.publication_mode" class="field-error" role="alert">{{ form.errors.publication_mode }}</p>
            </fieldset>
        </div>
        <div class="mt-5 flex flex-wrap items-center gap-3">
            <button v-if="can.display || isNew" class="btn btn-primary" :disabled="form.processing">{{ isNew ? 'Add standard' : 'Save' }}</button>
            <button v-if="!isNew && can.manage" type="button" class="btn btn-ghost text-alert" @click="remove">Remove from register</button>
        </div>
    </form>

    <template v-if="s">
        <!-- Requirements -->
        <section id="requirements" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-req">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <h2 id="h-req" class="font-serif text-xl">Applicable requirements</h2>
                <div role="group" aria-label="Filter requirements" class="flex gap-1 text-sm">
                    <button v-for="f in (['all', 'open', 'unreviewed'] as const)" :key="f" type="button" class="btn !px-3 !py-1" :class="reqFilter === f ? 'btn-primary' : 'btn-ghost'"
                        :aria-pressed="reqFilter === f" @click="reqFilter = f">{{ f === 'all' ? 'All' : f === 'open' ? `Open mandatory (${openCount})` : 'Not reviewed' }}</button>
                </div>
            </div>
            <p class="mt-1 text-sm text-ink-muted">Mandatory and conditional requirements must each be implemented or ruled not applicable before the standard can be verified. Recommended items are good practice.</p>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <caption class="sr-only">Requirements of {{ s.short_name }}</caption>
                    <thead class="text-xs uppercase tracking-wider text-ink-muted"><tr><th scope="col" class="p-2">Ref</th><th scope="col" class="p-2">Requirement</th><th scope="col" class="p-2">Obligation</th><th scope="col" class="p-2">Status</th><th scope="col" class="p-2">Review</th><th scope="col" class="p-2"><span class="sr-only">Actions</span></th></tr></thead>
                    <tbody class="divide-y divide-rule align-top">
                        <template v-for="r in reqs" :key="r.id">
                            <tr>
                                <td class="whitespace-nowrap p-2 font-mono text-xs">{{ r.ref }}</td>
                                <td class="p-2">{{ r.title }}
                                    <span v-if="r.condition_note" class="block text-xs text-ink-muted">Condition: {{ r.condition_note }}</span>
                                    <span v-if="r.implementation" class="block text-xs text-ink-muted">{{ r.implementation }}</span>
                                    <span v-if="r.check_key" class="mt-1 block text-xs">Automated check: {{ options.checks[r.check_key] }}
                                        <span v-if="checks?.[r.check_key]" :class="[tag, tone[checks[r.check_key].status]]" class="uppercase">{{ checks[r.check_key].status }}</span></span>
                                </td>
                                <td class="p-2">{{ options.obligations[r.obligation] }}</td>
                                <td class="p-2">
                                    <label v-if="can.manage" class="sr-only" :for="`st-${r.id}`">Status of {{ r.ref }}</label>
                                    <select v-if="can.manage" :id="`st-${r.id}`" :value="r.status" class="field !py-1 text-xs" @change="quickStatus(r, ($event.target as HTMLSelectElement).value)">
                                        <option v-for="(l, k) in options.requirementStatuses" :key="k" :value="k">{{ l }}</option></select>
                                    <span v-else :class="[tag, tone[r.status]]">{{ options.requirementStatuses[r.status] }}</span>
                                </td>
                                <td class="p-2 text-xs">
                                    <template v-if="r.reviewed_at">{{ r.reviewer }}<br />{{ date(r.reviewed_at) }}</template>
                                    <button v-else-if="can.verify" type="button" class="link" @click="review(r)">Mark reviewed</button>
                                    <span v-else class="text-ink-muted">Not reviewed</span>
                                </td>
                                <td class="whitespace-nowrap p-2 text-xs">
                                    <button v-if="can.manage" type="button" class="link" :aria-expanded="editing === r.id" @click="editing === r.id ? (editing = null) : startEdit(r)">Edit</button>
                                    <button v-if="can.manage" type="button" class="link ml-2 text-alert" @click="removeReq(r)">Remove</button>
                                </td>
                            </tr>
                            <tr v-if="editing === r.id">
                                <td colspan="6" class="bg-paper p-3">
                                    <form class="grid gap-3 md:grid-cols-4" @submit.prevent="saveReq(r)">
                                        <div><label :for="`rr-${r.id}`" class="field-label">Ref</label><input :id="`rr-${r.id}`" v-model="reqForm.ref" class="field" maxlength="48" /></div>
                                        <div class="md:col-span-3"><label :for="`rt-${r.id}`" class="field-label">Requirement</label><input :id="`rt-${r.id}`" v-model="reqForm.title" class="field" required maxlength="500" /></div>
                                        <div><label :for="`ro-${r.id}`" class="field-label">Obligation</label><select :id="`ro-${r.id}`" v-model="reqForm.obligation" class="field"><option v-for="(l, k) in options.obligations" :key="k" :value="k">{{ l }}</option></select></div>
                                        <div><label :for="`rs-${r.id}`" class="field-label">Status</label><select :id="`rs-${r.id}`" v-model="reqForm.status" class="field"><option v-for="(l, k) in options.requirementStatuses" :key="k" :value="k">{{ l }}</option></select></div>
                                        <div><label :for="`rc-${r.id}`" class="field-label">Automated check</label><select :id="`rc-${r.id}`" v-model="reqForm.check_key" class="field"><option value="">— none —</option><option v-for="(l, k) in options.checks" :key="k" :value="k">{{ l }}</option></select></div>
                                        <div><label :for="`rn-${r.id}`" class="field-label">Condition (if conditional)</label><input :id="`rn-${r.id}`" v-model="reqForm.condition_note" class="field" maxlength="255" /></div>
                                        <div class="md:col-span-4"><label :for="`ri-${r.id}`" class="field-label">How and where it is met / what remains</label><textarea :id="`ri-${r.id}`" v-model="reqForm.implementation" rows="2" class="field" maxlength="4000" /></div>
                                        <div class="md:col-span-4 flex gap-2"><button class="btn btn-primary" :disabled="reqForm.processing">Save requirement</button><button type="button" class="btn btn-ghost" @click="editing = null">Cancel</button></div>
                                        <p class="md:col-span-4 text-xs text-ink-muted">Saving a change clears the previous review, so a reviewer must look at it again.</p>
                                    </form>
                                </td>
                            </tr>
                        </template>
                        <tr v-if="!reqs.length"><td colspan="6" class="p-3 text-ink-muted">No requirements in this view.</td></tr>
                    </tbody>
                </table>
            </div>
            <details v-if="can.manage" class="mt-4">
                <summary class="cursor-pointer text-sm font-medium">Add a requirement</summary>
                <form class="mt-3 grid gap-3 md:grid-cols-4" @submit.prevent="addReq">
                    <div><label for="nr" class="field-label">Ref</label><input id="nr" v-model="newReq.ref" class="field" maxlength="48" /></div>
                    <div class="md:col-span-3"><label for="nt" class="field-label">Requirement</label><input id="nt" v-model="newReq.title" class="field" required maxlength="500" />
                        <p v-if="newReq.errors.title" class="field-error" role="alert">{{ newReq.errors.title }}</p></div>
                    <div><label for="no" class="field-label">Obligation</label><select id="no" v-model="newReq.obligation" class="field"><option v-for="(l, k) in options.obligations" :key="k" :value="k">{{ l }}</option></select></div>
                    <div><label for="ns" class="field-label">Status</label><select id="ns" v-model="newReq.status" class="field"><option v-for="(l, k) in options.requirementStatuses" :key="k" :value="k">{{ l }}</option></select></div>
                    <div class="md:col-span-2"><label for="ni" class="field-label">Implementation note</label><input id="ni" v-model="newReq.implementation" class="field" maxlength="4000" /></div>
                    <div><button class="btn btn-primary" :disabled="newReq.processing">Add</button></div>
                </form>
            </details>
        </section>

        <!-- Verification -->
        <section id="verification" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-ver">
            <h2 id="h-ver" class="font-serif text-xl">Internal verification — “Compliant with”</h2>
            <p class="mt-1 text-sm text-ink-muted">Records that HRI has implemented the standard's applicable requirements and checked them. This is a self-declaration. It is <strong>not</strong> a certification and never changes the certification status.</p>
            <p v-if="s.last_verified_on" class="mt-3 text-sm">Last verified {{ date(s.last_verified_on) }} by {{ s.verifier ?? '—' }}.<span v-if="s.verification_note" class="block text-ink-muted">“{{ s.verification_note }}”</span></p>
            <p v-if="openCount" class="mt-3 text-sm text-alert" role="status">{{ openCount }} mandatory or conditional requirement(s) are still open, so the standard cannot be verified yet.</p>
            <form v-if="can.verify" class="mt-3" @submit.prevent="verify">
                <label for="vn" class="field-label">Verification note (method, scope, who checked)</label>
                <textarea id="vn" v-model="verifyForm.note" rows="3" class="field" required minlength="10" maxlength="2000" :aria-invalid="!!(verifyForm.errors.note || (verifyForm.errors as Record<string, string>).verify)" />
                <p v-if="verifyForm.errors.note" class="field-error" role="alert">{{ verifyForm.errors.note }}</p>
                <p v-if="(verifyForm.errors as Record<string, string>).verify" class="field-error" role="alert">{{ (verifyForm.errors as Record<string, string>).verify }}</p>
                <button class="btn btn-primary mt-3" :disabled="verifyForm.processing || openCount > 0">Record internal verification</button>
                <p class="mt-1 text-xs text-ink-muted">You will be asked for your authenticator code.</p>
            </form>
        </section>

        <!-- Certification -->
        <section id="certification" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-cert">
            <h2 id="h-cert" class="font-serif text-xl">Formal certification or independent assessment</h2>
            <dl class="mt-3 grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2 lg:grid-cols-3">
                <div><dt class="text-ink-muted">Status</dt><dd><span :class="[tag, tone[s.expired ? 'expired' : s.certification_status]]">{{ s.expired ? 'Expired' : options.certification[s.certification_status] }}</span></dd></div>
                <div><dt class="text-ink-muted">Certifying / assessing body</dt><dd>{{ s.certifying_body ?? '—' }}</dd></div>
                <div><dt class="text-ink-muted">Certificate reference</dt><dd>{{ s.certificate_reference ?? '—' }}</dd></div>
                <div><dt class="text-ink-muted">Certification date</dt><dd>{{ date(s.certified_on) }}</dd></div>
                <div><dt class="text-ink-muted">Valid until</dt><dd>{{ date(s.expires_on) }}</dd></div>
                <div v-if="s.certification_approval"><dt class="text-ink-muted">Approval</dt>
                    <dd>{{ s.certification_approval.approved_by }}<template v-if="s.certification_approval.approval_reference"> ({{ s.certification_approval.approval_reference }})</template>,
                        recorded by {{ s.certification_approval.recorded_by }} on {{ when(s.certification_approval.recorded_at) }}</dd></div>
            </dl>
            <form v-if="can.certify" class="mt-5 grid gap-4 border-t border-rule pt-4 md:grid-cols-2" @submit.prevent="certify">
                <div><label for="cst" class="field-label">New certification status</label>
                    <select id="cst" v-model="certForm.certification_status" class="field"><option v-for="(l, k) in options.certification" :key="k" :value="k">{{ l }}</option></select></div>
                <div v-if="formal || certForm.certification_status === 'assessment_in_progress'"><label for="cb" class="field-label">Certifying / assessing body</label>
                    <input id="cb" v-model="certForm.certifying_body" class="field" maxlength="255" required />
                    <p v-if="certForm.errors.certifying_body" class="field-error" role="alert">{{ certForm.errors.certifying_body }}</p></div>
                <template v-if="formal">
                    <div class="md:col-span-2"><label for="cev" class="field-label">Certificate or assessment document</label>
                        <select id="cev" v-model="certForm.certificate_evidence_id" class="field" required aria-describedby="cev-h">
                            <option :value="null" disabled>Choose an uploaded certificate…</option>
                            <option v-for="c in certificates" :key="c.id" :value="c.id">{{ c.title }} (v{{ c.version }}{{ c.agency ? ', ' + c.agency : '' }}{{ c.assessed_on ? ', ' + date(c.assessed_on) : '' }})</option>
                        </select>
                        <p id="cev-h" class="mt-1 text-xs text-ink-muted">Upload the PDF under <a href="#evidence" class="link" @click="uploadKind = 'certificate'; showUpload = true">Evidence</a> with type “Certificate” first.</p>
                        <p v-if="certForm.errors.certificate_evidence_id" class="field-error" role="alert">{{ certForm.errors.certificate_evidence_id }}</p></div>
                    <div><label for="cref" class="field-label">Certificate / assessment reference number</label><input id="cref" v-model="certForm.certificate_reference" class="field" required maxlength="255" />
                        <p v-if="certForm.errors.certificate_reference" class="field-error" role="alert">{{ certForm.errors.certificate_reference }}</p></div>
                    <div><label for="con" class="field-label">Certification date</label><input id="con" v-model="certForm.certified_on" type="date" class="field" required />
                        <p v-if="certForm.errors.certified_on" class="field-error" role="alert">{{ certForm.errors.certified_on }}</p></div>
                    <div><label for="cex" class="field-label">Expiry date (if any)</label><input id="cex" v-model="certForm.expires_on" type="date" class="field" />
                        <p v-if="certForm.errors.expires_on" class="field-error" role="alert">{{ certForm.errors.expires_on }}</p></div>
                </template>
                <div><label for="cap" class="field-label">Approved by (name and designation)</label><input id="cap" v-model="certForm.approved_by" class="field" required minlength="3" maxlength="255" />
                    <p v-if="certForm.errors.approved_by" class="field-error" role="alert">{{ certForm.errors.approved_by }}</p></div>
                <div><label for="capr" class="field-label">Approval reference (office order / file no.)</label><input id="capr" v-model="certForm.approval_reference" class="field" maxlength="255" /></div>
                <div class="md:col-span-2"><label for="cnote" class="field-label">Note</label><textarea id="cnote" v-model="certForm.note" rows="2" class="field" maxlength="2000" />
                    <p v-if="certForm.errors.note" class="field-error" role="alert">{{ certForm.errors.note }}</p></div>
                <label class="md:col-span-2 inline-flex items-start gap-2 text-sm"><input v-model="certForm.confirm" type="checkbox" class="mt-1" />
                    <span>I confirm that this status reflects a certificate or assessment actually issued to HRI by the named body, and that the attached document is authentic.</span></label>
                <p v-if="certForm.errors.confirm" class="field-error md:col-span-2" role="alert">{{ certForm.errors.confirm }}</p>
                <div class="md:col-span-2"><button class="btn btn-primary" :disabled="certForm.processing">Record certification status</button>
                    <span class="ml-2 text-xs text-ink-muted">Requires your authenticator code. Logged with your name, IP address and the evidence.</span></div>
            </form>
            <p v-else class="mt-4 text-sm text-ink-muted">Only users with the certification permission can record or change a certification.</p>
        </section>

        <!-- Publication -->
        <section id="publication" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-pub">
            <h2 id="h-pub" class="font-serif text-xl">Publication</h2>
            <p class="mt-1 text-sm text-ink-muted">Mode: <strong>{{ s.publication_mode === 'auto' ? 'automatic' : 'manual' }}</strong>.
                <template v-if="s.published_at">Last published {{ when(s.published_at) }}<template v-if="s.publisher"> by {{ s.publisher }}</template>.</template><template v-else>Not published.</template></p>
            <div class="mt-3 grid gap-4 md:grid-cols-2">
                <div class="border border-rule p-3"><h3 class="text-xs uppercase tracking-wider text-ink-muted">Public website now</h3>
                    <p class="mt-1 font-medium">{{ s.published?.short_name ?? '—' }}</p><p class="text-sm">{{ publicLabel(s.published) }}</p>
                    <p class="text-xs text-ink-muted">{{ s.published?.show_in_footer ? 'Footer' : 'Not in footer' }} · {{ s.published?.show_on_page ? 'Compliance page' : 'Not on page' }}</p></div>
                <div class="border border-rule p-3" :class="s.has_unpublished_changes && 'border-gold'"><h3 class="text-xs uppercase tracking-wider text-ink-muted">After publishing</h3>
                    <p class="mt-1 font-medium">{{ s.draft.short_name }}</p><p class="text-sm">{{ publicLabel(s.draft) }}</p>
                    <p class="text-xs text-ink-muted">{{ s.draft.show_in_footer ? 'Footer' : 'Not in footer' }} · {{ s.draft.show_on_page ? 'Compliance page' : 'Not on page' }}</p></div>
            </div>
            <div v-if="can.publish" class="mt-4 flex flex-wrap gap-2">
                <button type="button" class="btn btn-primary" :disabled="!s.has_unpublished_changes && !!s.published" @click="publish">Publish to website</button>
                <button v-if="s.published" type="button" class="btn btn-ghost" @click="unpublish">Withdraw from website</button>
            </div>
        </section>

        <!-- Evidence -->
        <section id="evidence" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-ev">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <h2 id="h-ev" class="font-serif text-xl">Evidence</h2>
                <button v-if="can.evidence" type="button" class="btn btn-ghost" :aria-expanded="showUpload" @click="showUpload = !showUpload; newVersionOf = null">Upload evidence</button>
            </div>
            <p v-if="!can.evidence" class="mt-2 text-sm text-ink-muted">Evidence is confidential and visible only to users with the evidence permission.</p>
            <div v-if="showUpload && can.evidence" class="mt-4 border border-rule p-4">
                <EvidenceUpload :kinds="options.evidenceKinds" :standard-id="s.id" :kind="uploadKind" :supersedes="newVersionOf" id-prefix="sev" @done="showUpload = false; newVersionOf = null" />
            </div>
            <ul v-if="evidence?.length" class="mt-4 divide-y divide-rule text-sm">
                <li v-for="e in evidence" :key="e.id" class="flex flex-wrap items-start justify-between gap-3 py-3" :class="!e.current && 'opacity-70'">
                    <div>
                        <a :href="`${p}/compliance/evidence/${e.id}/download`" class="link font-medium">{{ e.title }}</a>
                        <span class="ml-1 text-xs">v{{ e.version }}<template v-if="!e.current"> (superseded)</template></span>
                        <span class="block text-xs text-ink-muted">{{ e.kind_label }} · {{ fmtSize(e.size) }}<template v-if="e.agency"> · {{ e.agency }}</template><template v-if="e.assessed_on"> · {{ date(e.assessed_on) }}</template><template v-if="e.officer"> · Officer: {{ e.officer }}</template></span>
                        <span class="block text-xs text-ink-muted">Uploaded {{ when(e.uploaded_at) }} by {{ e.uploaded_by ?? '—' }} · scan: {{ e.scan }} · SHA-256 {{ e.sha256.slice(0, 16) }}…</span>
                    </div>
                    <button v-if="e.current" type="button" class="link text-xs" @click="newVersionOf = e; showUpload = true">Upload new version</button>
                </li>
            </ul>
            <p v-else-if="can.evidence" class="mt-3 text-sm text-ink-muted">No evidence uploaded for this standard yet.</p>
        </section>

        <!-- Findings -->
        <section id="findings" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-fi">
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <h2 id="h-fi" class="font-serif text-xl">Findings &amp; corrective actions</h2>
                <Link v-if="can.records" :href="`${p}/content/compliance/create`" class="link text-sm">Record a finding</Link>
            </div>
            <ul v-if="records?.length" class="mt-3 divide-y divide-rule text-sm">
                <li v-for="r in records" :key="r.id" class="flex flex-wrap justify-between gap-2 py-2">
                    <span><Link v-if="can.records" :href="`${p}/content/compliance/${r.id}`" class="link">{{ r.title }}</Link><template v-else>{{ r.title }}</template>
                        <span class="block text-xs text-ink-muted">{{ r.category }}<template v-if="r.responsible_officer"> · {{ r.responsible_officer }}</template></span></span>
                    <span class="text-xs">{{ r.status.replace('_', ' ') }}<template v-if="r.severity"> · {{ r.severity }}</template><template v-if="r.due_on"> · due {{ date(r.due_on) }}</template></span>
                </li>
            </ul>
            <p v-else class="mt-3 text-sm text-ink-muted">No findings are linked to this standard.</p>
        </section>

        <!-- History -->
        <section id="history" class="card mt-8 scroll-mt-24 p-5" aria-labelledby="h-hi">
            <h2 id="h-hi" class="font-serif text-xl">Version history and audit trail</h2>
            <div class="mt-3 grid gap-6 lg:grid-cols-2">
                <div>
                    <h3 class="text-sm font-semibold">Versions</h3>
                    <ol class="mt-2 divide-y divide-rule text-sm">
                        <li v-for="r in revisions" :key="r.version" class="py-2"><span class="font-mono text-xs">v{{ r.version }}</span> {{ r.note }}
                            <span class="block text-xs text-ink-muted">{{ when(r.at) }} · {{ r.user ?? 'system' }} · {{ r.status }}</span></li>
                    </ol>
                </div>
                <div>
                    <h3 class="text-sm font-semibold">Audit log</h3>
                    <ol class="mt-2 divide-y divide-rule text-sm">
                        <li v-for="a in history" :key="a.id" class="py-2">
                            <details><summary class="cursor-pointer">{{ a.event.replace('compliance.', '').replaceAll('_', ' ') }} <span class="text-xs text-ink-muted">— {{ a.user ?? 'system' }}, {{ when(a.at) }}, IP {{ a.ip ?? '—' }}</span></summary>
                                <table v-if="a.new || a.old" class="mt-2 w-full text-xs"><caption class="sr-only">Changed values</caption>
                                    <thead><tr><th scope="col" class="p-1 text-left">Field</th><th scope="col" class="p-1 text-left">Before</th><th scope="col" class="p-1 text-left">After</th></tr></thead>
                                    <tbody><tr v-for="k in Object.keys({ ...(a.old ?? {}), ...(a.new ?? {}) })" :key="k" class="align-top"><th scope="row" class="p-1 text-left font-normal">{{ k }}</th>
                                        <td class="break-all p-1 text-ink-muted">{{ fmtVal(a.old?.[k]) }}</td><td class="break-all p-1">{{ fmtVal(a.new?.[k]) }}</td></tr></tbody></table>
                            </details>
                        </li>
                        <li v-if="!history?.length" class="py-2 text-ink-muted">No changes recorded yet.</li>
                    </ol>
                </div>
            </div>
        </section>
    </template>
</template>
