<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Logo from '@/Components/Site/Logo.vue';
import MainNav from '@/Components/Site/MainNav.vue';
import MobileNav from '@/Components/Site/MobileNav.vue';
import SmartLink from '@/Components/Site/SmartLink.vue';
import MediaImage from '@/Components/Site/MediaImage.vue';
import type { SharedProps } from '@/types';

const page = usePage<SharedProps & { seo?: { title: string } }>();
const menus = computed(() => page.props.menus ?? { primary: [], footer: [], quick: [] });
const q = ref('');
const search = () => q.value.trim() && router.get('/search', { q: q.value.trim() });
const social = ['Facebook', 'X (Twitter)', 'LinkedIn', 'YouTube'];
const footerLinks = computed(() => menus.value.footer.filter((l) => !social.includes(l.label)));
const socialLinks = computed(() => menus.value.footer.filter((l) => social.includes(l.label)));
const year = new Date().getFullYear();
// Footer compliance statement: entirely from the published register (Admin → Compliance & certifications).
const compliance = computed(() => page.props.compliance ?? null);
const fmtDate = (d: string) => new Date(d).toLocaleDateString('en-IN', { day: 'numeric', month: 'short', year: 'numeric' });
</script>

<template>
    <Head :title="page.props.seo?.title" />
    <a href="#main" class="sr-only-focusable fixed left-3 top-3 z-[100] bg-gold-bright px-4 py-2 font-semibold text-indigo-900">Skip to main content</a>

    <!-- GIGW: top utility bar with language, accessibility and quick institutional links -->
    <div data-topbar class="bg-indigo-900 text-[0.8rem] text-[#c8cfdd]">
        <div class="container-hri flex flex-wrap items-center justify-between gap-2 py-1.5">
            <p class="min-w-0">Government of India · Department of Atomic Energy</p>
            <ul class="hidden flex-wrap items-center gap-x-4 md:flex">
                <li v-for="l in menus.quick.slice(0, 7)" :key="l.label"><SmartLink :href="l.url" :new-tab="l.newTab" class="hover:text-white">{{ l.label }}</SmartLink></li>
                <li><a href="/hi/" lang="hi" class="font-medium text-white hover:underline">हिन्दी</a></li>
            </ul>
        </div>
    </div>

    <header class="sticky top-0 z-30 border-b border-rule bg-paper/95 backdrop-blur supports-[backdrop-filter]:bg-paper/85">
        <div class="container-hri relative flex items-center justify-between gap-2 sm:gap-6">
            <Link href="/" class="min-w-0 flex-1 py-3 xl:flex-none" title="Home"><Logo /></Link>
            <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                <MainNav :items="menus.primary" />
                <form role="search" class="hidden 2xl:block" @submit.prevent="search">
                    <label for="site-search" class="sr-only">Search the website</label>
                    <div class="flex items-center border border-rule bg-white focus-within:border-ink">
                        <input id="site-search" v-model="q" type="search" placeholder="Search people, papers, talks…" class="w-56 bg-transparent px-3 py-2 text-sm outline-none" autocomplete="off" />
                        <button type="submit" class="px-3 text-ink-soft hover:text-ink" aria-label="Search">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8" /><path d="M13 13l4.5 4.5" stroke="currentColor" stroke-width="1.8" /></svg>
                        </button>
                    </div>
                </form>
                <Link href="/search" class="btn btn-ghost px-2.5 py-2 sm:px-3 2xl:hidden" aria-label="Search">
                    <svg class="h-5 w-5" viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8" /><path d="M13 13l4.5 4.5" stroke="currentColor" stroke-width="1.8" /></svg>
                </Link>
                <MobileNav :items="menus.primary" :quick="menus.quick" />
            </div>
        </div>
    </header>

    <main id="main" tabindex="-1" class="outline-none">
        <slot />
    </main>

    <footer class="mt-24 bg-ink text-[#c8cfdd]">
        <div class="container-hri grid gap-10 py-14 md:grid-cols-12 [&>*]:min-w-0">
            <div class="md:col-span-4">
                <Logo inverse />
                <address class="mt-5 not-italic leading-relaxed [overflow-wrap:anywhere]">
                    {{ page.props.site.contact.address }}<br />
                    Tel: <a :href="`tel:${page.props.site.contact.phone.replace(/[^+\d]/g, '')}`" class="text-white hover:underline">{{ page.props.site.contact.phone }}</a>
                </address>
                <p class="mt-4 text-sm">An autonomous institute aided by the Department of Atomic Energy, Government of India.</p>
            </div>
            <nav aria-label="Footer" class="md:col-span-5">
                <h2 class="eyebrow !text-gold-bright mb-4">Information</h2>
                <ul class="grid grid-cols-1 gap-x-6 gap-y-2 text-sm min-[400px]:grid-cols-2 [&>li]:min-w-0 [overflow-wrap:anywhere]">
                    <li v-for="l in footerLinks" :key="l.label"><SmartLink :href="l.url" :new-tab="l.newTab" class="hover:text-white hover:underline">{{ l.label }}</SmartLink></li>
                </ul>
            </nav>
            <div class="md:col-span-3">
                <h2 class="eyebrow !text-gold-bright mb-4">Follow HRI</h2>
                <ul class="space-y-2 text-sm">
                    <li v-for="l in socialLinks" :key="l.label"><SmartLink :href="l.url" new-tab class="hover:text-white hover:underline">{{ l.label }}</SmartLink></li>
                </ul>
            </div>
        </div>
        <section v-if="compliance && Object.keys(compliance).length" class="border-t border-white/10" aria-labelledby="ft-compliance">
            <div class="container-hri py-8">
                <h2 id="ft-compliance" class="eyebrow !text-gold-bright">Standards &amp; Compliance</h2>
                <div class="mt-4 grid gap-6 text-sm sm:grid-cols-2 lg:grid-cols-4 [&>*]:min-w-0 [overflow-wrap:anywhere]">
                    <div v-if="compliance.certified?.length">
                        <h3 class="font-semibold text-white">Certified by</h3>
                        <ul class="mt-2 space-y-3">
                            <li v-for="c in compliance.certified" :key="c.key" class="flex gap-3">
                                <MediaImage v-if="c.badge" :media="c.badge" img-class="h-10 w-auto shrink-0 rounded-sm bg-white p-0.5" sizes="40px" />
                                <span class="min-w-0"><span class="text-white">{{ c.short_name }}</span><br />{{ c.certifying_body }}<template v-if="c.certificate_reference"> · Ref. {{ c.certificate_reference }}</template>
                                    <template v-if="c.expires_on"><br />Valid until {{ fmtDate(c.expires_on) }}</template></span>
                            </li>
                        </ul>
                    </div>
                    <div v-if="compliance.assessed?.length">
                        <h3 class="font-semibold text-white">Assessed against</h3>
                        <ul class="mt-2 space-y-3">
                            <li v-for="c in compliance.assessed" :key="c.key" class="flex gap-3">
                                <MediaImage v-if="c.badge" :media="c.badge" img-class="h-10 w-auto shrink-0 rounded-sm bg-white p-0.5" sizes="40px" />
                                <span class="min-w-0"><span class="text-white">{{ c.short_name }}</span><br />by {{ c.certifying_body }}<template v-if="c.certificate_reference"> · Ref. {{ c.certificate_reference }}</template>
                                    <template v-if="c.expires_on"><br />Valid until {{ fmtDate(c.expires_on) }}</template></span>
                            </li>
                        </ul>
                    </div>
                    <div v-if="compliance.compliant?.length">
                        <h3 class="font-semibold text-white">Compliant with</h3>
                        <ul class="mt-2 space-y-1">
                            <li v-for="c in compliance.compliant" :key="c.key">{{ c.short_name }}</li>
                        </ul>
                    </div>
                    <div v-if="compliance.in_progress?.length">
                        <h3 class="font-semibold text-white">Assessment in progress</h3>
                        <ul class="mt-2 space-y-1">
                            <li v-for="c in compliance.in_progress" :key="c.key">{{ c.short_name }}<template v-if="c.certifying_body"> ({{ c.certifying_body }})</template></li>
                        </ul>
                    </div>
                </div>
                <p class="mt-4 text-xs">“Compliant with” is HRI's own verified declaration; “Certified” and “Assessed” are issued by independent bodies.
                    <Link href="/website-compliance/" class="text-white underline">Details of each standard</Link></p>
            </div>
        </section>
        <div class="border-t border-white/10">
            <div class="container-hri flex flex-col gap-2 py-5 text-xs sm:flex-row sm:justify-between sm:gap-6 [overflow-wrap:anywhere]">
                <p>© {{ year }} Harish-Chandra Research Institute. Content owned and maintained by HRI.</p>
                <p class="flex flex-wrap gap-x-1"><Link href="/sitemap/" class="hover:text-white">Sitemap</Link> · <Link href="/web-info/" class="hover:text-white">Accessibility &amp; website policies</Link> · <Link href="/website-compliance/" class="hover:text-white">Standards &amp; compliance</Link></p>
            </div>
        </div>
    </footer>
</template>
