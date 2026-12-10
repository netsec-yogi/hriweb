<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/Site/PageHeader.vue';
import SectionRenderer from '@/Components/Site/SectionRenderer.vue';
import { fmtDate } from '@/format';
import type { Section, Seo } from '@/types';

defineProps<{
    page: { title: string; summary: string | null; layout: string; locale: string; path: string; updated: string | null; alternate: string | null };
    sections: Section[]; siblings: { label: string; url: string; current: boolean }[]; preview: boolean; seo: Seo;
}>();
</script>

<template>
    <div v-if="preview" role="status" class="bg-gold-bright px-4 py-2 text-center font-semibold text-indigo-900">Preview: this version is not yet public.</div>
    <div :lang="page.locale">
        <PageHeader :title="page.title" :crumbs="seo.breadcrumbs">
            <p v-if="page.alternate" class="mt-5"><Link :href="page.alternate" class="text-sm text-gold-bright underline" :lang="page.locale === 'hi' ? 'en' : 'hi'">{{ page.locale === 'hi' ? 'Read in English' : 'हिन्दी में पढ़ें' }}</Link></p>
        </PageHeader>
        <div class="container-hri grid grid-cols-1 gap-12 py-12 [&>*]:min-w-0" :class="siblings.length > 1 && 'lg:grid-cols-12'">
            <nav v-if="siblings.length > 1" aria-label="In this section" class="lg:col-span-3">
                <div class="lg:sticky lg:top-28">
                    <p class="eyebrow mb-3">In this section</p>
                    <ul class="border-l border-rule">
                        <li v-for="s in siblings" :key="s.url">
                            <Link :href="s.url" :aria-current="s.current ? 'page' : undefined" class="-ml-px block border-l-2 py-1.5 pl-4 text-sm"
                                :class="s.current ? 'border-gold font-semibold text-ink' : 'border-transparent text-ink-soft hover:border-ink-muted hover:text-ink'">{{ s.label }}</Link>
                        </li>
                    </ul>
                </div>
            </nav>
            <article :class="siblings.length > 1 ? 'lg:col-span-9' : page.layout === 'wide' ? '' : 'mx-auto w-full max-w-4xl'">
                <SectionRenderer :sections="sections" :narrow="siblings.length > 1" />
                <p v-if="page.updated" class="mt-12 border-t border-rule pt-4 text-sm text-ink-muted">Last updated: <time :datetime="page.updated">{{ fmtDate(page.updated) }}</time></p>
            </article>
        </div>
    </div>
</template>
