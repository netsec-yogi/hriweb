<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/Site/PageHeader.vue';
import ComplianceItem from '@/Components/Site/ComplianceItem.vue';
import type { ComplianceEntry, Seo } from '@/types';

const props = defineProps<{
    groups: Record<'certified' | 'assessed' | 'compliant' | 'in_progress' | 'other', ComplianceEntry[]>;
    categories: Record<string, string>;
    policies: { label: string; url: string }[];
    seo: Seo;
}>();
const sections = [
    { key: 'certified', title: 'Certifications', intro: 'Certificates issued to HRI by the authorised body.' },
    { key: 'assessed', title: 'Formal independent assessments', intro: 'Assessments completed by an authorised, independent agency.' },
    { key: 'compliant', title: 'Compliant with', intro: 'Standards whose applicable requirements HRI has implemented and verified internally. These are self-declarations, not certifications.' },
    { key: 'in_progress', title: 'Assessment in progress', intro: 'An independent assessment has started but is not complete.' },
    { key: 'other', title: 'Other applicable standards', intro: 'Standards that apply to this website and are being implemented or have not yet been fully verified.' },
] as const;
const visible = sections.filter((s) => props.groups[s.key]?.length);
</script>

<template>
    <PageHeader title="Website standards and compliance" eyebrow="About this website" :crumbs="seo.breadcrumbs" />
    <div class="container-hri grid gap-10 py-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="prose-hri">
                <p>The Harish-Chandra Research Institute website is built and maintained to Government of India website guidelines and to international standards for accessibility, security and privacy.
                    This page lists each standard that applies to the website and its current status.</p>
                <p>We distinguish carefully between two kinds of statement:</p>
                <ul>
                    <li><strong>Compliant with</strong>: HRI has implemented the standard's applicable requirements and checked them itself.</li>
                    <li><strong>Certified</strong> or <strong>formally assessed</strong>: an authorised, independent body has examined the website and issued a certificate or assessment.</li>
                </ul>
                <p>We do not display any certification mark unless the issuing body has authorised its use.</p>
            </div>
            <section v-for="sec in visible" :key="sec.key" class="mt-10" :aria-labelledby="`g-${sec.key}`">
                <h2 :id="`g-${sec.key}`" class="font-serif text-2xl">{{ sec.title }}</h2>
                <p class="mt-1 text-ink-muted">{{ sec.intro }}</p>
                <div class="mt-4 grid gap-4"><ComplianceItem v-for="s in groups[sec.key]" :key="s.key" :s="s" :categories="categories" /></div>
            </section>
            <p v-if="!visible.length" class="mt-8 text-ink-muted">The standards register is being prepared.</p>
        </div>
        <aside class="lg:col-span-4" aria-labelledby="pol">
            <div class="card p-5 lg:sticky lg:top-28">
                <h2 id="pol" class="font-serif text-xl">Policies and statements</h2>
                <ul class="mt-3 space-y-2">
                    <li v-for="l in policies" :key="l.url"><Link :href="l.url" class="link">{{ l.label }}</Link></li>
                </ul>
                <p class="mt-4 text-sm text-ink-muted">Found an accessibility barrier or a security problem? Please tell us through the
                    <Link href="/hrifeedback-helpdesk/" class="link">feedback and help desk</Link>.</p>
            </div>
        </aside>
    </div>
</template>
