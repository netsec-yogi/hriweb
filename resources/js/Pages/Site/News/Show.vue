<script setup lang="ts">
import PageHeader from '@/Components/Site/PageHeader.vue';
import { fmtDate } from '@/format';
import type { News, Seo } from '@/types';
import MediaImage from '@/Components/Site/MediaImage.vue';
defineProps<{ item: News; seo: Seo }>();
</script>

<template>
    <PageHeader :title="item.title" :eyebrow="fmtDate(item.date)" :crumbs="seo.breadcrumbs" />
    <article class="container-hri py-12">
        <MediaImage v-if="item.image" :media="item.image" caption priority sizes="(min-width: 768px) 720px, 100vw" img-class="mx-auto mb-8 w-full max-w-3xl" class="mx-auto mb-8 max-w-3xl" />
        <div class="prose-hri mx-auto" v-html="item.body" />
    </article>
</template>
