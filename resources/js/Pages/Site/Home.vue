<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import FareyMotif from '@/Components/Site/FareyMotif.vue';
import SectionRenderer from '@/Components/Site/SectionRenderer.vue';
import SmartLink from '@/Components/Site/SmartLink.vue';
import TalkItem from '@/Components/Site/TalkItem.vue';
import { fmtDate } from '@/format';
import type { Meeting, News, Section, Talk } from '@/types';

const props = defineProps<{ sections: Section[] | null; talks: Talk[]; meetings: Meeting[]; news: News[] }>();
const hero = computed(() => props.sections?.find((s) => s.type === 'hero'));
const rest = computed(() => (props.sections ?? []).filter((s) => s.type !== 'hero'));
</script>

<template>
    <!-- Hero: the Farey tessellation of the upper half-plane -->
    <section class="relative overflow-hidden bg-ink text-white" aria-labelledby="hero-title">
        <FareyMotif class="absolute inset-x-0 bottom-0 h-[115%] w-full text-gold-bright/70" :depth="6" />
        <div class="absolute inset-0 bg-gradient-to-r from-ink/95 via-ink/70 to-ink/10" aria-hidden="true" />
        <div class="container-hri relative grid gap-10 py-20 sm:py-28 lg:grid-cols-12">
            <div class="lg:col-span-8">
                <p class="eyebrow !text-gold-bright">{{ hero?.data.eyebrow ?? 'Prayagraj · Department of Atomic Energy' }}</p>
                <h1 id="hero-title" class="mt-5 font-serif text-[length:var(--text-display)] leading-[1.05] font-medium !text-white">
                    {{ hero?.data.heading ?? 'Fundamental research in mathematics and theoretical physics' }}
                </h1>
                <p v-if="hero?.data.body" class="mt-6 max-w-2xl text-lg leading-relaxed text-[#e3e7ef]">{{ hero.data.body }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <SmartLink :href="hero?.data.cta_url ?? '/academics/physics/research/'" class="btn btn-gold">{{ hero?.data.cta_label ?? 'Explore our research' }}</SmartLink>
                    <Link href="/about/history/" class="btn border border-white/40 text-white hover:bg-white/10">About HRI</Link>
                </div>
            </div>
            <aside class="self-end lg:col-span-4" aria-label="Institute at a glance">
                <dl class="grid grid-cols-2 gap-px border border-white/15 bg-white/15 text-center">
                    <div class="bg-ink/80 p-4"><dt class="text-xs uppercase tracking-wider text-[#c8cfdd]">Disciplines</dt><dd class="font-serif text-xl leading-9">Maths · Physics</dd></div>
                    <div class="bg-ink/80 p-4"><dt class="text-xs uppercase tracking-wider text-[#c8cfdd]">Degrees with</dt><dd class="font-serif text-xl leading-9">HBNI</dd></div>
                </dl>
            </aside>
        </div>
    </section>

    <div class="container-hri">
        <!-- Seminars + News, the two most frequently visited feeds -->
        <div class="grid gap-14 py-16 lg:grid-cols-12">
            <section class="lg:col-span-7" aria-labelledby="talks-h">
                <div class="flex items-end justify-between border-b border-ink pb-3">
                    <h2 id="talks-h" class="font-serif text-3xl">Seminars &amp; colloquia</h2>
                    <Link href="/talks/" class="link text-sm font-medium">All talks</Link>
                </div>
                <div v-if="talks.length" class="divide-y divide-rule"><TalkItem v-for="t in talks" :key="t.id" :talk="t" /></div>
                <p v-else class="py-6 text-ink-muted">No talks are scheduled this week. <Link href="/seminars/?when=past" class="link">Browse past seminars</Link>.</p>
            </section>

            <section class="lg:col-span-5" aria-labelledby="news-h">
                <div class="flex items-end justify-between border-b border-ink pb-3">
                    <h2 id="news-h" class="font-serif text-3xl">News &amp; announcements</h2>
                    <Link href="/news/" class="link text-sm font-medium">All news</Link>
                </div>
                <ul class="divide-y divide-rule">
                    <li v-for="(n, i) in news" :key="i" class="py-4">
                        <p class="flex items-center gap-2 text-sm text-ink-muted">
                            <time :datetime="n.date ?? undefined">{{ fmtDate(n.date) }}</time>
                            <span v-if="n.isNew" class="bg-gold-bright px-1.5 py-0.5 text-[0.7rem] font-bold uppercase tracking-wide text-indigo-900">New</span>
                        </p>
                        <SmartLink :href="n.url" class="link mt-1 block font-serif text-lg leading-snug">{{ n.title }}</SmartLink>
                    </li>
                    <li v-if="!news.length" class="py-6 text-ink-muted">No current announcements.</li>
                </ul>
                <div v-if="meetings.length" class="mt-10">
                    <h3 class="eyebrow mb-3">Conferences, schools &amp; workshops</h3>
                    <ul class="space-y-3">
                        <li v-for="m in meetings" :key="m.id" class="card p-4">
                            <p class="text-sm text-ink-muted">{{ fmtDate(m.start, { day: 'numeric', month: 'short' }) }}<template v-if="m.end && m.end !== m.start"> – {{ fmtDate(m.end) }}</template></p>
                            <SmartLink v-if="m.url" :href="m.url" class="link font-serif">{{ m.name }}</SmartLink><span v-else class="font-serif">{{ m.name }}</span>
                        </li>
                    </ul>
                </div>
            </section>
        </div>

        <!-- Editable blocks (Admin → Pages → Home): research areas, admissions, highlights -->
        <SectionRenderer :sections="rest" />

        <section class="mt-6 grid gap-px border border-rule bg-rule md:grid-cols-3" aria-label="Quick access">
            <Link href="/people/Mathematics/fac/" class="group bg-white p-6 hover:bg-paper"><p class="eyebrow">Directory</p><p class="mt-2 font-serif text-xl group-hover:underline decoration-gold">Mathematics faculty</p></Link>
            <Link href="/people/Physics/fac/" class="group bg-white p-6 hover:bg-paper"><p class="eyebrow">Directory</p><p class="mt-2 font-serif text-xl group-hover:underline decoration-gold">Physics faculty</p></Link>
            <Link href="/academics/physics/publications/" class="group bg-white p-6 hover:bg-paper"><p class="eyebrow">Research output</p><p class="mt-2 font-serif text-xl group-hover:underline decoration-gold">Publications</p></Link>
        </section>
    </div>
</template>
