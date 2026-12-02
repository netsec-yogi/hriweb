<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Crumb } from '@/types';
defineProps<{ items: Crumb[]; inverse?: boolean }>();
</script>

<template>
    <nav v-if="items.length > 1" aria-label="Breadcrumb" class="text-sm">
        <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
            <li v-for="(c, i) in items" :key="i" class="flex items-center gap-2">
                <span v-if="i > 0" aria-hidden="true" :class="inverse ? 'text-[#c8cfdd]' : 'text-ink-muted'">/</span>
                <Link v-if="c.url && i < items.length - 1" :href="c.url" :class="inverse ? 'text-[#e3e7ef] hover:text-white underline-offset-4 hover:underline' : 'text-ink-soft hover:text-gold underline-offset-4 hover:underline'">{{ c.label }}</Link>
                <span v-else :aria-current="i === items.length - 1 ? 'page' : undefined" :class="inverse ? 'text-white' : 'text-ink'">{{ c.label }}</span>
            </li>
        </ol>
    </nav>
</template>
