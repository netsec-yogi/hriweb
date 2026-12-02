<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import FareyMotif from '@/Components/Site/FareyMotif.vue';
const props = defineProps<{ status: number }>();
const text = computed(() => ({
    404: ['Page not found', 'The page you are looking for may have moved. Try the search or the sitemap.'],
    410: ['Page removed', 'This page has been permanently removed.'],
    403: ['Access denied', 'You do not have permission to view this page.'],
    429: ['Too many requests', 'Please wait a moment and try again.'],
    503: ['Down for maintenance', 'The website is being updated and will be back shortly.'],
}[props.status as 404] ?? ['Something went wrong', 'An unexpected error occurred. The web team has been notified.']));
</script>

<template>
    <section class="relative overflow-hidden bg-ink py-24 text-white">
        <FareyMotif class="absolute inset-0 h-full w-full text-gold-bright/30" :depth="5" />
        <div class="container-hri relative">
            <p class="eyebrow !text-gold-bright">Error {{ status }}</p>
            <h1 class="mt-3 font-serif text-5xl !text-white">{{ text[0] }}</h1>
            <p class="mt-4 max-w-xl text-lg text-[#e3e7ef]">{{ text[1] }}</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <Link href="/" class="btn btn-gold">Go to the homepage</Link>
                <Link href="/search" class="btn border border-white/40 text-white">Search</Link>
                <Link href="/sitemap/" class="btn border border-white/40 text-white">Sitemap</Link>
            </div>
        </div>
    </section>
</template>
