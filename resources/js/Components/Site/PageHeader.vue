<script setup lang="ts">
import Breadcrumbs from './Breadcrumbs.vue';
import FareyMotif from './FareyMotif.vue';
import type { Crumb } from '@/types';
defineProps<{ title: string; eyebrow?: string | null; lead?: string | null; crumbs?: Crumb[] }>();
</script>

<template>
    <header class="relative overflow-hidden bg-ink text-white">
        <FareyMotif class="absolute inset-x-0 bottom-0 h-full w-full text-gold-bright/40" :depth="6" :height="320" />
        <div class="container-hri relative py-10 sm:py-14">
            <Breadcrumbs v-if="crumbs" :items="crumbs" inverse class="mb-6" />
            <p v-if="eyebrow" class="eyebrow !text-gold-bright mb-3">{{ eyebrow }}</p>
            <h1 id="page-title" class="max-w-4xl font-serif text-3xl leading-tight !text-white sm:text-5xl">{{ title }}</h1>
            <p v-if="lead" class="mt-4 max-w-3xl text-lg text-[#e3e7ef]">{{ lead }}</p>
            <slot />
        </div>
    </header>
</template>
