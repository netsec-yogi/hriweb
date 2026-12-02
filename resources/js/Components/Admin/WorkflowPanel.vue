<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { fmtDateTime } from '@/format';

const props = defineProps<{
    base: string;
    wf: { status: string; statusLabel: string; actions: string[]; publicUrl: string | null;
        comments: { action: string; body: string | null; user: string | null; at: string }[];
        revisions: { id: number; version: number; status: string; note: string | null; user: string | null; at: string }[] };
}>();
const labels: Record<string, string> = { submit: 'Submit for review', start_review: 'Start review', approve: 'Approve', reject: 'Return to author', publish: 'Publish', unpublish: 'Unpublish', archive: 'Archive', restore: 'Restore from archive' };
const form = useForm({ action: '', comment: '' });
const act = (a: string) => {
    form.action = a;
    form.post(`${props.base}/workflow`, { preserveScroll: true, onSuccess: () => form.reset() });
};
const restore = (id: number, v: number) => confirm(`Restore version ${v} as a new draft?`) && router.post(`${props.base}/revisions/${id}/restore`, {}, { preserveScroll: true });
</script>

<template>
    <aside class="space-y-6" aria-label="Publishing workflow">
        <section class="card p-4">
            <h2 class="eyebrow">Status</h2>
            <p class="mt-1 font-serif text-2xl">{{ wf.statusLabel }}</p>
            <p class="mt-1 text-xs text-ink-muted">Draft → Submitted → Under review → Approved → Published</p>
            <a v-if="wf.publicUrl && wf.status === 'published'" :href="wf.publicUrl" target="_blank" class="link mt-2 inline-block text-sm">View live page</a>
            <div v-if="wf.actions.length" class="mt-4 space-y-2">
                <label for="wf-c" class="field-label">Comment for the record</label>
                <textarea id="wf-c" v-model="form.comment" rows="3" class="field text-sm" />
                <p v-if="form.errors.comment || form.errors.action" class="field-error" role="alert">{{ form.errors.comment || form.errors.action }}</p>
                <div class="flex flex-wrap gap-2">
                    <button v-for="a in wf.actions" :key="a" type="button" class="btn px-3 py-1.5 text-sm" :disabled="form.processing"
                        :class="a === 'publish' || a === 'approve' ? 'btn-primary' : a === 'reject' ? 'btn-danger' : 'btn-ghost'" @click="act(a)">{{ labels[a] ?? a }}</button>
                </div>
            </div>
        </section>
        <section class="card p-4">
            <h2 class="eyebrow">Review history</h2>
            <ol class="mt-2 space-y-2 text-sm">
                <li v-for="(c, i) in wf.comments" :key="i" class="border-l-2 border-rule pl-3">
                    <p><strong>{{ labels[c.action] ?? c.action }}</strong> · {{ c.user ?? 'system' }}</p>
                    <p class="text-xs text-ink-muted">{{ fmtDateTime(c.at) }}</p>
                    <p v-if="c.body" class="mt-1">{{ c.body }}</p>
                </li>
                <li v-if="!wf.comments.length" class="text-ink-muted">No activity yet.</li>
            </ol>
        </section>
        <section class="card p-4">
            <h2 class="eyebrow">Versions</h2>
            <ol class="mt-2 divide-y divide-rule text-sm">
                <li v-for="r in wf.revisions" :key="r.id" class="flex items-center justify-between gap-2 py-2">
                    <span>v{{ r.version }} · {{ r.note }}<br /><span class="text-xs text-ink-muted">{{ r.user ?? 'system' }}, {{ fmtDateTime(r.at) }}</span></span>
                    <button type="button" class="text-xs underline" @click="restore(r.id, r.version)">Restore</button>
                </li>
            </ol>
        </section>
    </aside>
</template>
