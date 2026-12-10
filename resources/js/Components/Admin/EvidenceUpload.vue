<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { watch } from 'vue';
import type { SharedProps } from '@/types';

/** Upload evidence (or a new version of existing evidence). Files go to private storage and are never overwritten. */
const props = defineProps<{
    kinds: Record<string, string>;
    standards?: Record<string, string>;
    records?: Record<string, string>;
    standardId?: number | null;
    kind?: string | null;
    supersedes?: { id: number; title: string; version: number; kind: string } | null;
    accept?: string;
    idPrefix?: string;
}>();
const emit = defineEmits<{ done: [] }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const id = (s: string) => `${props.idPrefix ?? 'ev'}-${s}`;
const form = useForm({
    kind: props.kind ?? '', title: props.supersedes?.title ?? '', standard_id: props.standardId ?? null as number | null, compliance_record_id: null as number | null,
    supersedes_id: props.supersedes?.id ?? null, assessed_on: '', agency: '', responsible_officer: '', notes: '', file: null as File | null,
});
watch(() => props.supersedes, (s) => { form.supersedes_id = s?.id ?? null; if (s) form.title = s.title; });
const submit = () => form.post(`${p}/compliance/evidence`, { forceFormData: true, preserveScroll: true, onSuccess: () => { form.reset(); emit('done'); } });
</script>

<template>
    <form class="grid gap-3 sm:grid-cols-2" @submit.prevent="submit">
        <p v-if="supersedes" class="sm:col-span-2 rounded-sm bg-paper p-2 text-sm" role="status">
            Uploading <strong>version {{ supersedes.version + 1 }}</strong> of “{{ supersedes.title }}”. Version {{ supersedes.version }} stays available.
        </p>
        <div v-if="!supersedes">
            <label :for="id('kind')" class="field-label">Type of evidence</label>
            <select :id="id('kind')" v-model="form.kind" class="field" required :aria-invalid="!!form.errors.kind">
                <option value="" disabled>Choose…</option>
                <option v-for="(l, k) in kinds" :key="k" :value="k">{{ l }}</option>
            </select>
            <p v-if="form.errors.kind" class="field-error" role="alert">{{ form.errors.kind }}</p>
        </div>
        <div>
            <label :for="id('title')" class="field-label">Title</label>
            <input :id="id('title')" v-model="form.title" class="field" required maxlength="255" :aria-invalid="!!form.errors.title" />
            <p v-if="form.errors.title" class="field-error" role="alert">{{ form.errors.title }}</p>
        </div>
        <div v-if="standards && !supersedes">
            <label :for="id('std')" class="field-label">Related standard</label>
            <select :id="id('std')" v-model="form.standard_id" class="field">
                <option :value="null">— none —</option>
                <option v-for="(l, k) in standards" :key="k" :value="Number(k)">{{ l }}</option>
            </select>
        </div>
        <div v-if="records && !supersedes">
            <label :for="id('rec')" class="field-label">Related finding / corrective action</label>
            <select :id="id('rec')" v-model="form.compliance_record_id" class="field">
                <option :value="null">— none —</option>
                <option v-for="(l, k) in records" :key="k" :value="Number(k)">{{ l }}</option>
            </select>
        </div>
        <div><label :for="id('date')" class="field-label">Assessment / report date</label><input :id="id('date')" v-model="form.assessed_on" type="date" class="field" /></div>
        <div><label :for="id('agency')" class="field-label">Agency / auditor</label><input :id="id('agency')" v-model="form.agency" class="field" maxlength="255" /></div>
        <div><label :for="id('officer')" class="field-label">Responsible officer</label><input :id="id('officer')" v-model="form.responsible_officer" class="field" maxlength="255" /></div>
        <div class="sm:col-span-2"><label :for="id('notes')" class="field-label">Notes</label><textarea :id="id('notes')" v-model="form.notes" rows="2" class="field" maxlength="4000" /></div>
        <div class="sm:col-span-2">
            <label :for="id('file')" class="field-label">File</label>
            <input :id="id('file')" type="file" class="field" required :accept="accept ?? '.pdf,.docx,.xlsx,.odt,.ods,.csv,.txt,.png,.jpg,.jpeg'" :aria-describedby="id('fh')" :aria-invalid="!!form.errors.file"
                @input="form.file = ($event.target as HTMLInputElement).files?.[0] ?? null" />
            <p :id="id('fh')" class="mt-1 text-xs text-ink-muted">Stored privately, scanned for malware and fingerprinted (SHA-256). Certificates must be PDF.</p>
            <p v-if="form.errors.file" class="field-error" role="alert">{{ form.errors.file }}</p>
        </div>
        <div class="sm:col-span-2"><button class="btn btn-primary" :disabled="form.processing">{{ supersedes ? 'Upload new version' : 'Upload evidence' }}</button></div>
    </form>
</template>
