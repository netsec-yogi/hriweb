<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { SharedProps } from '@/types';

const page = usePage<SharedProps>();
const admin = computed(() => page.props.admin!);
const current = (url: string) => (url === admin.value.prefix ? page.url === url : page.url.startsWith(url));
const logout = () => router.post(`${admin.value.prefix}/logout`);
</script>

<template>
    <Head><meta name="robots" content="noindex, nofollow" /></Head>
    <a href="#admin-main" class="sr-only-focusable fixed left-3 top-3 z-[100] bg-gold-bright px-4 py-2 font-semibold text-indigo-900">Skip to content</a>
    <div class="flex min-h-screen bg-[#f4f2ec]">
        <aside class="hidden w-64 shrink-0 bg-ink text-[#c8cfdd] md:block">
            <div class="border-b border-white/10 p-5">
                <p class="font-serif text-lg text-white">HRI Admin Portal</p>
                <p class="text-xs">Restricted · all actions are audited</p>
            </div>
            <nav aria-label="Administration" class="p-3">
                <ul class="space-y-0.5 text-sm">
                    <li v-for="n in admin.nav" :key="n.url">
                        <Link :href="n.url" :aria-current="current(n.url) ? 'page' : undefined" class="block rounded-sm px-3 py-2"
                            :class="current(n.url) ? 'bg-white/10 font-semibold text-white' : 'hover:bg-white/5 hover:text-white'">{{ n.label }}</Link>
                    </li>
                </ul>
            </nav>
        </aside>
        <div class="flex min-w-0 grow flex-col">
            <header class="flex items-center justify-between gap-4 border-b border-rule bg-white px-6 py-3">
                <details class="md:hidden">
                    <summary class="btn btn-ghost px-3 py-1.5">Menu</summary>
                    <nav aria-label="Administration (mobile)" class="absolute left-0 right-0 z-50 mt-2 bg-ink p-3 text-white">
                        <Link v-for="n in admin.nav" :key="n.url" :href="n.url" class="block px-3 py-2">{{ n.label }}</Link>
                    </nav>
                </details>
                <p class="text-sm text-ink-muted">Signed in as <span class="font-medium text-ink">{{ admin.user.name }}</span> · {{ admin.user.roles.join(', ') }}</p>
                <div class="flex items-center gap-3">
                    <a href="/" target="_blank" class="text-sm text-ink-soft underline">View site</a>
                    <Link :href="`${admin.prefix}/account`" class="text-sm text-ink-soft underline">My account</Link>
                    <button type="button" class="btn btn-ghost px-3 py-1.5 text-sm" @click="logout">Sign out</button>
                </div>
            </header>
            <div v-if="page.props.flash.success || page.props.flash.error || page.props.flash.status" class="px-6 pt-4" role="status" aria-live="polite">
                <p v-if="page.props.flash.success" class="border-l-4 border-success bg-[#edf5ee] px-4 py-3 text-sm">{{ page.props.flash.success }}</p>
                <p v-if="page.props.flash.error" class="border-l-4 border-alert bg-[#fbeeec] px-4 py-3 text-sm">{{ page.props.flash.error }}</p>
                <p v-if="page.props.flash.status" class="border-l-4 border-gold bg-paper-deep px-4 py-3 text-sm">{{ page.props.flash.status }}</p>
            </div>
            <main id="admin-main" tabindex="-1" class="min-w-0 grow p-6 outline-none"><slot /></main>
        </div>
    </div>
</template>
