<script setup lang="ts">
import { dayParts } from '@/format';
import type { Talk } from '@/types';
import MediaImage from '@/Components/Site/MediaImage.vue';
const props = defineProps<{ talk: Talk; headingLevel?: 'h2' | 'h3' | 'h4' }>();
const d = dayParts(props.talk.date);
const labels: Record<string, string> = { seminar: 'Seminar', colloquium: 'Colloquium', 'foundation-day': 'Foundation Day Lecture', triveni: 'Triveni Lecture', mehta: 'Mehta Lecture', 'harish-chandra': 'Harish-Chandra Lecture' };
</script>

<template>
    <article class="flex gap-5 py-5">
        <div v-if="d" class="w-16 shrink-0 border-t-2 border-gold pt-2 text-center" aria-hidden="true">
            <div class="font-serif text-3xl leading-none text-ink">{{ d.day }}</div>
            <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-ink-muted">{{ d.month }} · {{ d.weekday }}</div>
        </div>
        <div class="min-w-0 grow">
            <p class="eyebrow">{{ labels[talk.category] ?? talk.category }}<template v-if="talk.discipline"> · {{ talk.discipline }}</template></p>
            <component :is="headingLevel ?? 'h3'" class="mt-1 font-serif text-xl leading-snug">{{ talk.title }}</component>
            <p class="mt-1 text-ink-soft"><span class="font-medium text-ink">{{ talk.speaker }}</span><template v-if="talk.affiliation">, {{ talk.affiliation }}</template></p>
            <p class="mt-1 text-sm text-ink-muted">
                <time :datetime="talk.date ?? undefined">{{ talk.date }}</time><template v-if="talk.time"> · {{ talk.time }}</template><template v-if="talk.venue"> · {{ talk.venue }}</template>
            </p>
            <details v-if="talk.abstract" class="mt-2">
                <summary class="cursor-pointer text-sm font-medium text-gold">Abstract</summary>
                <div class="prose-hri mt-2 !text-base" v-html="talk.abstract" />
            </details>
        </div>
        <MediaImage v-if="talk.image" :media="talk.image" sizes="96px" cover img-class="hidden h-28 w-24 shrink-0 object-cover sm:block" />
    </article>
</template>
