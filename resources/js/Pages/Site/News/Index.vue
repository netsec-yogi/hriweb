<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHeader from '@/Components/Site/PageHeader.vue';
import Pagination from '@/Components/Site/Pagination.vue';
import SmartLink from '@/Components/Site/SmartLink.vue';
import { fmtDate } from '@/format';
import type { News, Paginated, Seo } from '@/types';
import MediaImage from '@/Components/Site/MediaImage.vue';
defineProps<{ items: Paginated<News>; title: string; seo: Seo }>();
</script>

<template>
    <PageHeader :title="title" eyebrow="Institute" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <ul class="max-w-4xl divide-y divide-rule border-y border-rule">
            <li v-for="(n, i) in items.data" :key="i" class="flex gap-5 py-5">
                <MediaImage v-if="n.image" :media="{ ...n.image, alt: '' }" sizes="160px" cover img-class="hidden h-24 w-36 shrink-0 object-cover sm:block" />
                <div class="min-w-0">
                <p class="text-sm text-ink-muted"><time :datetime="n.date ?? undefined">{{ fmtDate(n.date) }}</time><template v-if="n.kind === 'award'"> · Award</template></p>
                <h2 class="mt-1 font-serif text-xl"><SmartLink :href="n.url" class="link">{{ n.title }}</SmartLink></h2>
                </div>
            </li>
        </ul>
        <p v-if="!items.data.length" class="text-ink-muted">No items.</p>
        <Pagination :links="items.links" />
        <p class="mt-8"><Link href="/archives/" class="link">News archive</Link> · <Link href="/awards/" class="link">Awards &amp; honours</Link></p>
    </div>
</template>
