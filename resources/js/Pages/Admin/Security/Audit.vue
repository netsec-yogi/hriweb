<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import Pagination from '@/Components/Site/Pagination.vue';
import { fmtDateTime } from '@/format';
import type { Paginated, SharedProps } from '@/types';
interface L { id: number; at: string; user: string | null; event: string; subject: string | null; ip: string | null; old: any; new: any }
const props = defineProps<{ logs: Paginated<L>; event: string | null }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const ev = ref(props.event ?? '');
</script>

<template>
    <Head title="Audit log · HRI Admin" />
    <h1 class="font-serif text-3xl">Audit log</h1>
    <p class="mt-2 text-sm text-ink-soft">Append-only record of every administrative change. Retained for at least one year and mirrored to the central log server.</p>
    <form role="search" class="mt-4 flex items-end gap-2" @submit.prevent="router.get(`${p}/audit`, { event: ev || undefined })">
        <div><label for="ae" class="field-label">Event starts with</label><input id="ae" v-model="ev" class="field w-64" placeholder="e.g. security., content.publish" /></div>
        <button class="btn btn-ghost">Filter</button>
    </form>
    <div class="mt-6 overflow-x-auto border border-rule bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Time</th><th scope="col" class="p-3">User</th><th scope="col" class="p-3">Event</th><th scope="col" class="p-3">Subject</th><th scope="col" class="p-3">IP</th><th scope="col" class="p-3">Details</th></tr></thead>
            <tbody class="divide-y divide-rule">
                <tr v-for="l in logs.data" :key="l.id" class="align-top">
                    <td class="p-3 whitespace-nowrap">{{ fmtDateTime(l.at) }}</td><td class="p-3">{{ l.user ?? 'system' }}</td><td class="p-3 font-mono text-xs">{{ l.event }}</td>
                    <td class="p-3">{{ l.subject }}</td><td class="p-3 font-mono text-xs">{{ l.ip }}</td>
                    <td class="p-3"><details v-if="l.old || l.new"><summary class="cursor-pointer underline">changes</summary><pre class="mt-2 max-w-md overflow-auto bg-paper-deep p-2 text-xs">{{ JSON.stringify({ before: l.old, after: l.new }, null, 1) }}</pre></details></td>
                </tr>
            </tbody>
        </table>
    </div>
    <Pagination :links="logs.links" />
</template>
