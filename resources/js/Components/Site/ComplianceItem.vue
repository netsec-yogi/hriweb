<script setup lang="ts">
import MediaImage from '@/Components/Site/MediaImage.vue';
import SmartLink from '@/Components/Site/SmartLink.vue';
import type { ComplianceEntry } from '@/types';

defineProps<{ s: ComplianceEntry; categories: Record<string, string> }>();
const date = (d: string | null) => (d ? new Date(d).toLocaleDateString('en-IN', { day: 'numeric', month: 'long', year: 'numeric' }) : null);
const compliance: Record<string, string> = { compliant: 'Implemented and internally verified', in_progress: 'Implementation in progress', not_verified: 'Not yet verified' };
const certification: Record<string, string> = { certified: 'Certified', assessed: 'Formally assessed', assessment_in_progress: 'Independent assessment in progress', none: 'No formal assessment yet', withdrawn: 'Certificate no longer valid' };
</script>

<template>
    <article class="card p-5">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 [overflow-wrap:anywhere]">
                <h3 class="font-serif text-xl">{{ s.name }}<span v-if="s.version" class="text-ink-muted"> — {{ s.version }}</span></h3>
                <p v-if="s.issuing_authority" class="text-sm text-ink-muted">{{ s.issuing_authority }}</p>
            </div>
            <MediaImage v-if="s.badge" :media="s.badge" img-class="h-16 w-auto shrink-0" sizes="64px" />
        </div>
        <p v-if="s.description" class="mt-3">{{ s.description }}</p>
        <dl class="mt-4 grid gap-x-6 gap-y-2 text-sm sm:grid-cols-2 [&>*]:min-w-0 [overflow-wrap:anywhere]">
            <div><dt class="font-semibold">Implementation</dt><dd>{{ compliance[s.compliance_status] }}<template v-if="s.last_verified_on && s.compliance_status === 'compliant'"> (last verified {{ date(s.last_verified_on) }})</template></dd></div>
            <div><dt class="font-semibold">Independent assessment</dt><dd>{{ s.expired ? 'Certificate expired' : certification[s.certification_status] }}</dd></div>
            <div v-if="s.certifying_body && s.certification_status !== 'none'"><dt class="font-semibold">{{ s.certification_status === 'certified' ? 'Certified by' : 'Assessed by' }}</dt><dd>{{ s.certifying_body }}</dd></div>
            <div v-if="s.certificate_reference"><dt class="font-semibold">Certificate reference</dt><dd>{{ s.certificate_reference }}</dd></div>
            <div v-if="s.certified_on"><dt class="font-semibold">Validity</dt><dd>{{ date(s.certified_on) }}<template v-if="s.expires_on"> to {{ date(s.expires_on) }}</template></dd></div>
            <div><dt class="font-semibold">Category</dt><dd>{{ categories[s.category] ?? s.category }}</dd></div>
        </dl>
        <ul v-if="s.certificate_url || s.verification_url || s.details_url" class="mt-4 flex flex-wrap gap-x-5 gap-y-1 text-sm">
            <li v-if="s.certificate_url"><a :href="s.certificate_url" class="link">View certificate <span class="text-ink-muted">(PDF)</span></a></li>
            <li v-if="s.verification_url"><SmartLink :href="s.verification_url" new-tab class="link">Verify with the issuing body</SmartLink></li>
            <li v-if="s.details_url"><SmartLink :href="s.details_url" class="link">More information</SmartLink></li>
        </ul>
    </article>
</template>
