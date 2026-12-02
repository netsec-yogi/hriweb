<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/Site/PageHeader.vue';
import type { Seo } from '@/types';
defineProps<{ discipline: { slug: string; name: string }; groups: { key: string; label: string; url: string; count: number }[]; seo: Seo }>();
</script>

<template>
    <PageHeader :title="`People in ${discipline.name}`" eyebrow="Directory" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-12">
        <ul class="grid gap-px border border-rule bg-rule sm:grid-cols-2 lg:grid-cols-3">
            <li v-for="g in groups" :key="g.key" class="bg-white">
                <Link :href="g.url" class="group block p-6 hover:bg-paper">
                    <span class="font-serif text-4xl text-gold">{{ g.count }}</span>
                    <span class="mt-2 block font-serif text-xl text-ink group-hover:underline decoration-gold">{{ g.label }}</span>
                </Link>
            </li>
        </ul>
        <p v-if="!groups.length" class="text-ink-muted">The directory for this group is being updated.</p>
        <p class="mt-8"><Link :href="`/academics/${discipline.slug.toLowerCase()}/alumni/`" class="link">Alumni and past members</Link></p>
    </div>
</template>
