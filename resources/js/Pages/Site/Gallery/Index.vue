<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/Site/PageHeader.vue';
import MediaImage from '@/Components/Site/MediaImage.vue';
import type { MediaImg, Seo } from '@/types';
defineProps<{ galleries: { title: string; url: string; count: number; cover: MediaImg | null }[]; seo: Seo }>();
</script>

<template>
    <PageHeader title="Photo galleries" eyebrow="Institute" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <li v-for="g in galleries" :key="g.url" class="card group relative overflow-hidden">
                <MediaImage v-if="g.cover" :media="{ ...g.cover, alt: '' }" cover sizes="(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw" img-class="aspect-[4/3] w-full object-cover" />
                <div class="p-4">
                    <h2 class="font-serif text-xl"><Link :href="g.url" class="after:absolute after:inset-0 group-hover:underline decoration-gold underline-offset-4">{{ g.title }}</Link></h2>
                    <p class="text-sm text-ink-muted">{{ g.count }} photographs</p>
                </div>
            </li>
        </ul>
        <p v-if="!galleries.length" class="text-ink-muted">No galleries yet.</p>
    </div>
</template>
