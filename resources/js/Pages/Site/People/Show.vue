<script setup lang="ts">
import PageHeader from '@/Components/Site/PageHeader.vue';
import type { MediaImg, Seo } from '@/types';
import MediaImage from '@/Components/Site/MediaImage.vue';

interface Pub { id: number; title: string; journal: string | null; year: number | null; url: string | null; arxiv_id: string | null; doi: string | null; other_authors: string | null }
defineProps<{
    person: { name: string; email: string | null; phone: string | null; room: string | null; website: string | null; orcid: string | null; photo: MediaImg | null; research: string | null; interests: string | null; biography: string | null; positions: { title: string; discipline: string; group: string | null }[] };
    top: Pub[]; publications: Record<string, Pub[]>; discipline: { slug: string; name: string }; seo: Seo;
}>();
</script>

<template>
    <PageHeader :title="person.name" :eyebrow="person.positions.map((p) => `${p.title}, ${p.discipline}`).join(' · ')" :crumbs="seo.breadcrumbs" />
    <div class="container-hri grid grid-cols-1 gap-12 py-12 lg:grid-cols-12 [&>*]:min-w-0">
        <aside class="lg:col-span-4">
            <MediaImage v-if="person.photo" :media="person.photo" sizes="(min-width: 768px) 320px, 100vw" priority img-class="mb-6 w-full max-w-xs border border-rule object-cover" />
            <dl class="space-y-4 text-sm">
                <div v-if="person.email"><dt class="eyebrow">E-mail</dt><dd class="mt-1 text-ink">{{ person.email }}</dd></div>
                <div v-if="person.phone"><dt class="eyebrow">Office telephone</dt><dd class="mt-1 text-ink">{{ person.phone }}</dd></div>
                <div v-if="person.room"><dt class="eyebrow">Office</dt><dd class="mt-1 text-ink">Room {{ person.room }}</dd></div>
                <div v-if="person.website"><dt class="eyebrow">Website</dt><dd class="mt-1"><a :href="person.website" class="link break-all" rel="noopener noreferrer" target="_blank">{{ person.website.replace(/^https?:\/\//, '') }}<span class="sr-only"> (opens in a new tab)</span></a></dd></div>
                <div v-if="person.orcid"><dt class="eyebrow">ORCID</dt><dd class="mt-1"><a :href="`https://orcid.org/${person.orcid}`" class="link" rel="noopener noreferrer" target="_blank">{{ person.orcid }}</a></dd></div>
            </dl>
        </aside>
        <div class="lg:col-span-8">
            <section v-if="person.research" aria-labelledby="ra" class="mb-10">
                <h2 id="ra" class="font-serif text-2xl">Research</h2>
                <p class="prose-hri mt-3">{{ person.research }}</p>
                <p v-if="person.interests" class="mt-3 text-ink-soft">{{ person.interests }}</p>
            </section>
            <section v-if="person.biography" aria-labelledby="bio" class="mb-10">
                <h2 id="bio" class="font-serif text-2xl">Biography</h2>
                <div class="prose-hri mt-3" v-html="person.biography" />
            </section>
            <section v-if="top.length" aria-labelledby="top" class="mb-10">
                <h2 id="top" class="font-serif text-2xl">Selected publications</h2>
                <ol class="mt-4 space-y-3">
                    <li v-for="p in top" :key="p.id" class="border-l-2 border-gold pl-4">
                        <a v-if="p.url" :href="p.url" class="link font-serif" rel="noopener noreferrer" target="_blank">{{ p.title }}</a><span v-else class="font-serif">{{ p.title }}</span>
                        <p class="text-sm text-ink-muted">{{ [p.journal, p.year].filter(Boolean).join(', ') }}</p>
                    </li>
                </ol>
            </section>
            <section v-if="Object.keys(publications).length" aria-labelledby="pubs">
                <h2 id="pubs" class="font-serif text-2xl">Publications at HRI</h2>
                <div v-for="(list, year) in publications" :key="year" class="mt-6">
                    <h3 class="eyebrow mb-2">{{ year || 'Undated' }}</h3>
                    <ul class="space-y-3">
                        <li v-for="p in list" :key="p.id">
                            <a v-if="p.url" :href="p.url" class="link" rel="noopener noreferrer" target="_blank">{{ p.title }}</a><span v-else>{{ p.title }}</span>
                            <span class="text-sm text-ink-muted">{{ p.journal ? ` · ${p.journal}` : '' }}</span>
                            <a v-if="p.arxiv_id" :href="`https://arxiv.org/abs/${p.arxiv_id}`" class="ml-2 text-sm text-gold underline" rel="noopener noreferrer" target="_blank">arXiv:{{ p.arxiv_id }}</a>
                        </li>
                    </ul>
                </div>
            </section>
        </div>
    </div>
</template>
