<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import Pagination from '@/Components/Site/Pagination.vue';
import { fmtDateTime } from '@/format';
import type { Paginated, SharedProps } from '@/types';

interface E { id: number; at: string; user: string | null; email: string | null; outcome: string; ip: string; agent: string }
interface N { id: number; cidr: string; label: string; user: string | null; emergency: boolean; expires: string | null; expired: boolean }
interface S { id: string; user: string | null; ip: string; agent: string; last: string; current: boolean }
defineProps<{ events: Paginated<E>; summary: Record<string, number>; topDeniedIps: { ip_address: string; n: number }[]; sessions: S[]; networks: N[];
    configNetworks: string[]; enforced: boolean; yourIp: string; users: { id: number; name: string }[]; outcome: string | null }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const form = useForm({ cidr: '', label: '', user_id: null as number | null, is_emergency: false, expires_at: '', justification: '' });
const addNet = () => form.post(`${p}/security/networks`, { preserveScroll: true, onSuccess: () => form.reset() });
const removeNet = (n: N) => confirm(`Remove ${n.cidr}? Administrators on this network will lose access.`) && router.delete(`${p}/security/networks/${n.id}`, { preserveScroll: true });
const revoke = (s: S) => confirm('End this session?') && router.delete(`${p}/security/sessions/${s.id}`, { preserveScroll: true });
const tone: Record<string, string> = { success: 'text-success', failed: 'text-alert', '2fa_failed': 'text-alert', ip_denied: 'text-alert', locked: 'text-alert', throttled: 'text-alert' };
</script>

<template>
    <Head title="Security centre · HRI Admin" />
    <h1 class="font-serif text-3xl">Security centre</h1>
    <p v-if="!enforced" class="mt-4 border-l-4 border-alert bg-[#fbeeec] p-3 text-sm" role="alert"><strong>IP binding is disabled</strong> (HRI_ENFORCE_IP_BINDING=false). Enable it in production.</p>

    <section class="mt-6 grid gap-px border border-rule bg-rule md:grid-cols-6" aria-label="Last 7 days">
        <div v-for="(n, k) in summary" :key="k" class="bg-white p-4"><p class="text-xs uppercase tracking-wider text-ink-muted">{{ String(k).replace('_', ' ') }} (7 days)</p><p class="font-serif text-3xl" :class="tone[k as string]">{{ n }}</p></div>
    </section>

    <section class="card mt-8 p-5" aria-labelledby="nets">
        <h2 id="nets" class="font-serif text-xl">Trusted networks (IP binding)</h2>
        <p class="mt-1 text-sm text-ink-soft">Your current address: <code class="bg-paper-deep px-1">{{ yourIp }}</code>. Institution-wide ranges from server configuration: <code class="bg-paper-deep px-1">{{ configNetworks.join(', ') || 'none' }}</code></p>
        <table class="mt-4 w-full text-left text-sm">
            <thead class="bg-paper-deep"><tr><th scope="col" class="p-2">Range</th><th scope="col" class="p-2">Label</th><th scope="col" class="p-2">Applies to</th><th scope="col" class="p-2">Expires</th><th scope="col" class="p-2"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody class="divide-y divide-rule">
                <tr v-for="n in networks" :key="n.id" :class="n.expired && 'opacity-50'">
                    <td class="p-2 font-mono">{{ n.cidr }}</td><td class="p-2">{{ n.label }} <span v-if="n.emergency" class="ml-1 bg-alert px-1.5 text-xs font-bold text-white">EMERGENCY</span></td>
                    <td class="p-2">{{ n.user ?? 'Whole institution' }}</td><td class="p-2">{{ n.expires ? fmtDateTime(n.expires) : 'never' }}</td>
                    <td class="p-2 text-right"><button type="button" class="text-alert underline" @click="removeNet(n)">Remove</button></td>
                </tr>
            </tbody>
        </table>
        <form class="mt-5 grid gap-3 border-t border-rule pt-5 md:grid-cols-3" @submit.prevent="addNet">
            <div><label for="nc" class="field-label">IP or CIDR range</label><input id="nc" v-model="form.cidr" class="field font-mono" placeholder="203.0.113.10/32" /><p v-if="form.errors.cidr" class="field-error">{{ form.errors.cidr }}</p></div>
            <div><label for="nl" class="field-label">Label</label><input id="nl" v-model="form.label" class="field" placeholder="HRI campus gateway" /></div>
            <div><label for="nu" class="field-label">Applies to</label><select id="nu" v-model="form.user_id" class="field"><option :value="null">Whole institution</option><option v-for="u in users" :key="u.id" :value="u.id">{{ u.name }} only</option></select></div>
            <div class="md:col-span-2"><label for="nj" class="field-label">Justification (recorded)</label><input id="nj" v-model="form.justification" class="field" /><p v-if="form.errors.justification" class="field-error">{{ form.errors.justification }}</p></div>
            <div class="space-y-2">
                <label class="flex items-center gap-2 text-sm"><input v-model="form.is_emergency" type="checkbox" class="accent-ink" /> Emergency access (max 72 h)</label>
                <div><label for="ne" class="field-label">Expires</label><input id="ne" v-model="form.expires_at" type="datetime-local" class="field" /><p v-if="form.errors.expires_at" class="field-error">{{ form.errors.expires_at }}</p></div>
            </div>
            <div class="md:col-span-3"><button class="btn btn-primary" :disabled="form.processing">Add network</button> <span class="ml-2 text-xs text-ink-muted">Security administrators are notified of every change.</span></div>
        </form>
    </section>

    <section class="card mt-8 p-5" aria-labelledby="sess">
        <h2 id="sess" class="font-serif text-xl">Active admin sessions</h2>
        <table class="mt-3 w-full text-left text-sm">
            <thead class="bg-paper-deep"><tr><th scope="col" class="p-2">User</th><th scope="col" class="p-2">IP</th><th scope="col" class="p-2">Browser</th><th scope="col" class="p-2">Last activity</th><th scope="col" class="p-2"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody class="divide-y divide-rule">
                <tr v-for="s in sessions" :key="s.id"><td class="p-2">{{ s.user }}</td><td class="p-2 font-mono">{{ s.ip }}</td><td class="p-2">{{ s.agent }}</td><td class="p-2">{{ fmtDateTime(s.last) }}</td>
                    <td class="p-2 text-right"><span v-if="s.current" class="text-xs text-ink-muted">this session</span><button v-else type="button" class="text-alert underline" @click="revoke(s)">End</button></td></tr>
            </tbody>
        </table>
    </section>

    <div class="mt-8 grid gap-8 xl:grid-cols-[1fr_18rem]">
        <section class="card p-5" aria-labelledby="ev">
            <div class="flex flex-wrap items-center justify-between gap-3"><h2 id="ev" class="font-serif text-xl">Authentication events</h2>
                <label class="text-sm">Show <select :value="outcome ?? ''" class="field ml-1 inline-block w-auto py-1" @change="router.get(`${p}/security`, { outcome: ($event.target as HTMLSelectElement).value || undefined }, { preserveScroll: true })">
                    <option value="">all</option><option v-for="o in ['success', 'failed', '2fa_failed', 'ip_denied', 'locked', 'throttled', 'timeout', 'logout']" :key="o" :value="o">{{ o }}</option></select></label></div>
            <table class="mt-3 w-full text-left text-sm">
                <thead class="bg-paper-deep"><tr><th scope="col" class="p-2">Time</th><th scope="col" class="p-2">Account</th><th scope="col" class="p-2">Outcome</th><th scope="col" class="p-2">IP</th></tr></thead>
                <tbody class="divide-y divide-rule"><tr v-for="e in events.data" :key="e.id"><td class="p-2 whitespace-nowrap">{{ fmtDateTime(e.at) }}</td><td class="p-2">{{ e.user ?? e.email }}</td><td class="p-2 font-medium" :class="tone[e.outcome]">{{ e.outcome }}</td><td class="p-2 font-mono">{{ e.ip }}</td></tr></tbody>
            </table>
            <Pagination :links="events.links" />
        </section>
        <section class="card p-5" aria-labelledby="top"><h2 id="top" class="font-serif text-xl">Top suspicious IPs (7 days)</h2>
            <ol class="mt-3 space-y-1 text-sm"><li v-for="t in topDeniedIps" :key="t.ip_address" class="flex justify-between font-mono"><span>{{ t.ip_address }}</span><span>{{ t.n }}</span></li></ol></section>
    </div>
</template>
