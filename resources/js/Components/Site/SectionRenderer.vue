<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import SmartLink from './SmartLink.vue';
import TalkItem from './TalkItem.vue';
import FareyMotif from './FareyMotif.vue';
import MediaImage from './MediaImage.vue';
import { fileSize, fmtDate } from '@/format';
import type { Section } from '@/types';

// Rich-text fields (html) are sanitised server-side with an allow-list before storage; v-html is safe here.
defineProps<{ sections: Section[]; narrow?: boolean }>();
</script>

<template>
    <template v-for="s in sections" :key="s.id">
        <section v-if="s.type === 'hero'" class="relative -mx-[clamp(1rem,3vw,2rem)] mb-12 overflow-hidden bg-ink px-[clamp(1rem,3vw,2rem)] py-16 text-white">
            <MediaImage v-if="s.data.image_media" :media="s.data.image_media" priority cover sizes="100vw" img-class="absolute inset-0 h-full w-full object-cover opacity-35" class="contents" />
            <FareyMotif v-else class="absolute inset-0 h-full w-full text-gold-bright/40" />
            <div class="relative max-w-3xl">
                <p v-if="s.data.eyebrow" class="eyebrow !text-gold-bright">{{ s.data.eyebrow }}</p>
                <h2 class="mt-3 font-serif text-4xl !text-white">{{ s.data.heading }}</h2>
                <p v-if="s.data.body" class="mt-4 text-lg text-[#e3e7ef]">{{ s.data.body }}</p>
                <SmartLink v-if="s.data.cta_url" :href="s.data.cta_url" class="btn btn-gold mt-6">{{ s.data.cta_label || 'Learn more' }}</SmartLink>
            </div>
        </section>

        <section v-else-if="s.type === 'rich_text' || s.type === 'legacy_html'" class="mb-10" :aria-labelledby="s.data.heading ? `h-${s.id}` : undefined">
            <h2 v-if="s.data.heading" :id="`h-${s.id}`" class="mb-4 font-serif text-2xl">{{ s.data.heading }}</h2>
            <div class="prose-hri" v-html="s.data.html" />
        </section>

        <aside v-else-if="s.type === 'callout'" class="mb-10 border-l-4 p-5" role="note"
            :class="{ 'border-gold bg-paper-deep': s.data.tone === 'info', 'border-alert bg-[#fbeeec]': s.data.tone === 'important', 'border-success bg-[#edf5ee]': s.data.tone === 'success' }">
            <h2 v-if="s.data.heading" class="font-serif text-lg">{{ s.data.heading }}</h2>
            <div class="prose-hri !text-base" v-html="s.data.html" />
        </aside>

        <section v-else-if="s.type === 'cards'" class="mb-14" :aria-labelledby="`h-${s.id}`">
            <h2 v-if="s.data.heading" :id="`h-${s.id}`" class="font-serif text-3xl">{{ s.data.heading }}</h2>
            <p v-if="s.data.intro" class="mt-2 max-w-3xl text-lg text-ink-soft">{{ s.data.intro }}</p>
            <ul class="mt-6 grid gap-px border border-rule bg-rule sm:grid-cols-2" :class="narrow ? '' : s.data.items?.length % 4 === 0 ? 'lg:grid-cols-4' : 'lg:grid-cols-3'">
                <li v-for="(c, i) in s.data.items" :key="i" class="group relative bg-white p-6 transition-colors hover:bg-paper">
                    <MediaImage v-if="c.image_media" :media="{ ...c.image_media, alt: c.url ? '' : c.image_media.alt }" cover sizes="(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw" img-class="-mx-6 -mt-6 mb-4 aspect-[16/9] w-[calc(100%+3rem)] max-w-none object-cover" />
                    <span v-if="c.symbol" class="math-symbol text-3xl text-gold" aria-hidden="true">{{ c.symbol }}</span>
                    <h3 class="mt-2 font-serif text-xl">
                        <SmartLink v-if="c.url" :href="c.url" class="after:absolute after:inset-0 group-hover:underline decoration-gold underline-offset-4">{{ c.title }}</SmartLink>
                        <template v-else>{{ c.title }}</template>
                    </h3>
                    <p v-if="c.body" class="mt-2 text-ink-soft">{{ c.body }}</p>
                </li>
            </ul>
        </section>

        <section v-else-if="s.type === 'link_list'" class="mb-10" :aria-labelledby="`h-${s.id}`">
            <h2 v-if="s.data.heading" :id="`h-${s.id}`" class="mb-3 font-serif text-2xl">{{ s.data.heading }}</h2>
            <ul class="divide-y divide-rule border-y border-rule">
                <li v-for="(l, i) in s.data.items" :key="i" class="flex flex-wrap items-baseline justify-between gap-2 py-3">
                    <SmartLink :href="l.url" class="link font-medium">{{ l.label }}</SmartLink>
                    <span v-if="l.note" class="text-sm text-ink-muted">{{ l.note }}</span>
                </li>
            </ul>
        </section>

        <div v-else-if="s.type === 'image' && s.data.src_media" class="mb-10">
            <MediaImage :media="s.data.src_media" caption :sizes="narrow ? '(min-width: 1024px) 720px, 100vw' : '(min-width: 1280px) 1200px, 100vw'" img-class="w-full border border-rule" />
        </div>

        <section v-else-if="s.type === 'gallery'" class="mb-10" :aria-labelledby="`h-${s.id}`">
            <h2 v-if="s.data.heading" :id="`h-${s.id}`" class="mb-4 font-serif text-2xl">{{ s.data.heading }}</h2>
            <ul class="grid grid-cols-2 gap-3 md:grid-cols-3">
                <li v-for="(g, i) in s.data.items" :key="i"><MediaImage :media="g" caption cover sizes="(min-width: 768px) 33vw, 50vw" img-class="aspect-[4/3] w-full object-cover" /></li>
            </ul>
        </section>

        <section v-else-if="s.type === 'stats'" class="mb-12">
            <dl class="grid grid-cols-2 gap-px border border-rule bg-rule md:grid-cols-4">
                <div v-for="(st, i) in s.data.items" :key="i" class="bg-white p-6">
                    <dt class="text-sm text-ink-muted">{{ st.label }}</dt>
                    <dd class="font-serif text-4xl text-ink">{{ st.value }}</dd>
                </div>
            </dl>
        </section>

        <figure v-else-if="s.type === 'quote'" class="mb-12 border-l-2 border-gold pl-6">
            <blockquote class="font-serif text-2xl italic leading-snug text-ink">{{ s.data.text }}</blockquote>
            <figcaption v-if="s.data.attribution" class="mt-3 text-ink-muted">— {{ s.data.attribution }}</figcaption>
        </figure>

        <section v-else-if="s.type === 'latest_news'" class="mb-12" :aria-labelledby="`h-${s.id}`">
            <h2 :id="`h-${s.id}`" class="mb-4 font-serif text-2xl">{{ s.data.heading || 'Latest news' }}</h2>
            <ul class="divide-y divide-rule border-y border-rule">
                <li v-for="(n, i) in s.items ?? []" :key="i" class="py-4">
                    <p class="text-sm text-ink-muted"><time :datetime="n.date">{{ fmtDate(n.date) }}</time></p>
                    <SmartLink :href="n.url" class="link font-serif text-lg">{{ n.title }}</SmartLink>
                </li>
            </ul>
        </section>

        <section v-else-if="s.type === 'upcoming_talks'" class="mb-12" :aria-labelledby="`h-${s.id}`">
            <h2 :id="`h-${s.id}`" class="font-serif text-2xl">{{ s.data.heading || 'Upcoming seminars & colloquia' }}</h2>
            <div v-if="s.items?.length" class="divide-y divide-rule"><TalkItem v-for="t in s.items" :key="t.id" :talk="t" /></div>
            <p v-else class="mt-3 text-ink-muted">No talks are scheduled at the moment. <Link href="/seminars/?when=past" class="link">See past talks</Link>.</p>
        </section>

        <section v-else-if="s.type === 'upcoming_meetings'" class="mb-12" :aria-labelledby="`h-${s.id}`">
            <h2 :id="`h-${s.id}`" class="mb-4 font-serif text-2xl">{{ s.data.heading || 'Conferences & workshops' }}</h2>
            <ul class="divide-y divide-rule border-y border-rule">
                <li v-for="m in s.items ?? []" :key="m.id" class="py-4">
                    <p class="text-sm text-ink-muted">{{ fmtDate(m.start) }}<template v-if="m.end && m.end !== m.start"> – {{ fmtDate(m.end) }}</template></p>
                    <SmartLink v-if="m.url" :href="m.url" class="link font-serif text-lg">{{ m.name }}</SmartLink>
                    <span v-else class="font-serif text-lg">{{ m.name }}</span>
                </li>
            </ul>
        </section>

        <section v-else-if="s.type === 'people_list'" class="mb-12">
            <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <li v-for="p in s.items ?? []" :key="p.url" class="card p-4"><Link :href="p.url" class="link font-serif text-lg">{{ p.name }}</Link><p class="text-sm text-ink-muted">{{ p.designation }}</p></li>
            </ul>
        </section>

        <section v-else-if="s.type === 'documents'" class="mb-12" :aria-labelledby="`h-${s.id}`">
            <h2 v-if="s.data.heading" :id="`h-${s.id}`" class="mb-3 font-serif text-2xl">{{ s.data.heading }}</h2>
            <ul class="divide-y divide-rule border-y border-rule">
                <li v-for="(d, i) in s.items ?? []" :key="i" class="flex items-baseline justify-between gap-4 py-3">
                    <a :href="d.url" class="link">{{ d.title }}</a>
                    <span class="shrink-0 text-sm text-ink-muted">{{ d.mime.includes('pdf') ? 'PDF' : 'File' }}, {{ fileSize(d.size) }}</span>
                </li>
            </ul>
        </section>
    </template>
</template>
