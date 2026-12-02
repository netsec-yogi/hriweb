<script setup lang="ts">
import PageHeader from '@/Components/Site/PageHeader.vue';
import Pagination from '@/Components/Site/Pagination.vue';
import { fmtDate } from '@/format';
import type { Meeting, Paginated, Seo } from '@/types';
import MediaImage from '@/Components/Site/MediaImage.vue';
defineProps<{ meetings: Paginated<Meeting>; seo: Seo }>();
</script>

<template>
    <PageHeader title="Conferences, Schools & Workshops" eyebrow="Academic activities" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <ul class="max-w-4xl divide-y divide-rule border-y border-rule">
            <li v-for="m in meetings.data" :key="m.id" class="flex gap-5 py-6">
                <MediaImage v-if="m.image" :media="m.image" sizes="128px" cover img-class="hidden h-40 w-28 shrink-0 object-cover sm:block" />
                <div class="min-w-0">
                <p class="eyebrow">{{ m.kind }}<template v-if="m.scope"> · {{ m.scope }}</template></p>
                <h2 class="mt-1 font-serif text-xl">
                    <a v-if="m.url" :href="m.url" class="link" rel="noopener noreferrer" target="_blank">{{ m.name }}<span class="sr-only"> (opens in a new tab)</span></a><template v-else>{{ m.name }}</template>
                </h2>
                <p class="mt-1 text-sm text-ink-muted"><time :datetime="m.start ?? undefined">{{ fmtDate(m.start) }}</time><template v-if="m.end && m.end !== m.start"> – <time :datetime="m.end">{{ fmtDate(m.end) }}</time></template></p>
                <div v-if="m.description" class="prose-hri mt-3 !text-base" v-html="m.description" />
                </div>
            </li>
        </ul>
        <Pagination :links="meetings.links" />
    </div>
</template>
