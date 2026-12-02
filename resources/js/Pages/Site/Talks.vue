<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/Site/PageHeader.vue';
import Pagination from '@/Components/Site/Pagination.vue';
import TalkItem from '@/Components/Site/TalkItem.vue';
import type { Paginated, Seo, Talk } from '@/types';
defineProps<{ title: string; talks: Paginated<Talk>; when: 'upcoming' | 'past'; seo: Seo }>();
</script>

<template>
    <PageHeader :title="title" eyebrow="Academic activities" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <nav aria-label="Time period" class="mb-6 flex gap-2">
            <Link href="?when=upcoming" :aria-current="when === 'upcoming' ? 'page' : undefined" class="border px-4 py-2 text-sm" :class="when === 'upcoming' ? 'border-ink bg-ink text-white' : 'border-rule bg-white'">Upcoming</Link>
            <Link href="?when=past" :aria-current="when === 'past' ? 'page' : undefined" class="border px-4 py-2 text-sm" :class="when === 'past' ? 'border-ink bg-ink text-white' : 'border-rule bg-white'">Past</Link>
        </nav>
        <div class="max-w-4xl divide-y divide-rule border-y border-rule"><TalkItem v-for="t in talks.data" :key="t.id" :talk="t" heading-level="h2" /></div>
        <p v-if="!talks.data.length" class="py-6 text-ink-muted">{{ when === 'upcoming' ? 'No talks are scheduled at the moment.' : 'No past talks found.' }}</p>
        <Pagination :links="talks.links" />
    </div>
</template>
