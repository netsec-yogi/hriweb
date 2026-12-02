<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
defineProps<{ links: { url: string | null; label: string; active: boolean }[] }>();
const clean = (l: string) => l.replace('&laquo;', '«').replace('&raquo;', '»');
</script>

<template>
    <nav v-if="links.length > 3" aria-label="Pagination" class="mt-10">
        <ul class="flex flex-wrap gap-1">
            <li v-for="(l, i) in links" :key="i">
                <Link v-if="l.url" :href="l.url" preserve-scroll class="block min-w-10 border px-3 py-2 text-center text-sm"
                    :class="l.active ? 'border-ink bg-ink text-white' : 'border-rule bg-white text-ink hover:border-ink'" :aria-current="l.active ? 'page' : undefined">{{ clean(l.label) }}</Link>
                <span v-else class="block min-w-10 border border-rule px-3 py-2 text-center text-sm text-ink-muted">{{ clean(l.label) }}</span>
            </li>
        </ul>
    </nav>
</template>
