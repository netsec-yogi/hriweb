<script setup lang="ts">
import PageHeader from '@/Components/Site/PageHeader.vue';
import SmartLink from '@/Components/Site/SmartLink.vue';
import type { Seo } from '@/types';
defineProps<{ sections: Record<string, { url: string; title: string }[]>; seo: Seo }>();
</script>

<template>
    <PageHeader title="Sitemap" :crumbs="seo.breadcrumbs" />
    <div class="container-hri columns-1 gap-10 py-10 md:columns-2 lg:columns-3">
        <section v-for="(links, name) in sections" :key="name" class="mb-8 break-inside-avoid">
            <h2 class="mb-2 font-serif text-xl">{{ name }}</h2>
            <ul class="space-y-1 text-sm"><li v-for="l in links" :key="l.url"><SmartLink :href="l.url" class="link">{{ l.title }}</SmartLink></li></ul>
        </section>
    </div>
</template>
