<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import FareyMotif from '@/Components/Site/FareyMotif.vue';
defineProps<{ title: string }>();
</script>

<template>
    <Head :title="`${title} · HRI Admin`"><meta name="robots" content="noindex, nofollow" /></Head>
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-ink px-4 py-12">
        <FareyMotif class="absolute inset-x-0 bottom-0 h-full w-full text-gold-bright/30" :depth="6" />
        <div class="relative w-full max-w-md bg-white p-8 shadow-2xl">
            <p class="eyebrow">HRI Admin Portal</p>
            <h1 class="mt-2 font-serif text-3xl">{{ title }}</h1>
            <slot />
            <p class="mt-8 border-t border-rule pt-4 text-xs text-ink-muted">Authorised users only. Access is restricted to approved networks; every sign-in and action is recorded.</p>
        </div>
    </main>
</template>
