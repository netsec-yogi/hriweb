<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import type { SharedProps } from '@/types';
defineProps<{
    counts: Record<string, number>;
    pending: { resource: string; id: number; title: string; status: string; updated: string }[];
    mine: { id: number; title: string; path: string }[];
    security: null | { failed24h: number; denied24h: number; locked: number; unscanned: number; openFindings: number };
}>();
const p = usePage<SharedProps>().props.admin!.prefix;
</script>

<template>
    <Head title="Dashboard · HRI Admin" />
    <h1 class="font-serif text-3xl">Dashboard</h1>
    <dl class="mt-6 grid grid-cols-2 gap-px border border-rule bg-rule md:grid-cols-6">
        <div v-for="(n, k) in counts" :key="k" class="bg-white p-4"><dt class="text-xs uppercase tracking-wider text-ink-muted">{{ k }}</dt><dd class="font-serif text-3xl">{{ n }}</dd></div>
    </dl>
    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        <section class="card p-5" aria-labelledby="q">
            <h2 id="q" class="font-serif text-xl">Awaiting review or publication</h2>
            <ul class="mt-3 divide-y divide-rule text-sm">
                <li v-for="i in pending" :key="i.resource + i.id" class="flex justify-between gap-4 py-2">
                    <Link :href="`${p}/content/${i.resource}/${i.id}`" class="link">{{ i.title }}</Link>
                    <span class="shrink-0 text-ink-muted">{{ i.status }} · {{ i.updated }}</span>
                </li>
                <li v-if="!pending.length" class="py-2 text-ink-muted">Nothing is waiting.</li>
            </ul>
        </section>
        <section class="card p-5" aria-labelledby="m">
            <h2 id="m" class="font-serif text-xl">My drafts</h2>
            <ul class="mt-3 divide-y divide-rule text-sm">
                <li v-for="d in mine" :key="d.id" class="py-2"><Link :href="`${p}/content/pages/${d.id}`" class="link">{{ d.title }}</Link> <span class="text-ink-muted">{{ d.path }}</span></li>
                <li v-if="!mine.length" class="py-2 text-ink-muted">No drafts.</li>
            </ul>
        </section>
        <section v-if="security" class="card p-5 lg:col-span-2" aria-labelledby="s">
            <h2 id="s" class="font-serif text-xl">Security, last 24 hours</h2>
            <dl class="mt-3 grid grid-cols-2 gap-4 text-sm md:grid-cols-5">
                <div><dt class="text-ink-muted">Failed sign-ins</dt><dd class="font-serif text-2xl" :class="security.failed24h > 20 && 'text-alert'">{{ security.failed24h }}</dd></div>
                <div><dt class="text-ink-muted">Blocked by IP binding</dt><dd class="font-serif text-2xl">{{ security.denied24h }}</dd></div>
                <div><dt class="text-ink-muted">Locked accounts</dt><dd class="font-serif text-2xl" :class="{ 'text-alert': security.locked > 0 }">{{ security.locked }}</dd></div>
                <div><dt class="text-ink-muted">Unscanned uploads</dt><dd class="font-serif text-2xl" :class="{ 'text-alert': security.unscanned > 0 }">{{ security.unscanned }}</dd></div>
                <div><dt class="text-ink-muted">Open compliance items</dt><dd class="font-serif text-2xl">{{ security.openFindings }}</dd></div>
            </dl>
            <Link :href="`${p}/security`" class="link mt-4 inline-block text-sm">Open the security centre</Link>
        </section>
    </div>
</template>
