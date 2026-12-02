<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { fmtDate } from '@/format';
import type { SharedProps } from '@/types';
defineProps<{ recoveryRemaining: number; passwordChanged: string | null; networks: { cidr: string; label: string }[] }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const regen = () => window.confirm('Generate new recovery codes? Your old codes will stop working.') && router.post(`${p}/two-factor/recovery-codes`);
const form = useForm({ current_password: '', password: '', password_confirmation: '' });
</script>

<template>
    <Head title="My account · HRI Admin" />
    <h1 class="font-serif text-3xl">My account</h1>
    <div class="mt-6 grid gap-8 lg:grid-cols-2">
        <form class="card space-y-4 p-5" @submit.prevent="form.put(`${p}/account/password`, { onSuccess: () => form.reset() })">
            <h2 class="font-serif text-xl">Change password</h2>
            <p class="text-sm text-ink-muted">Last changed: {{ passwordChanged ? fmtDate(passwordChanged) : 'never' }}. At least 14 characters with upper- and lower-case letters, digits and symbols; passwords found in known breaches are refused.</p>
            <div><label for="cp" class="field-label">Current password</label><input id="cp" v-model="form.current_password" type="password" class="field" autocomplete="current-password" /><p v-if="form.errors.current_password" class="field-error">{{ form.errors.current_password }}</p></div>
            <div><label for="np" class="field-label">New password</label><input id="np" v-model="form.password" type="password" class="field" autocomplete="new-password" /><p v-if="form.errors.password" class="field-error">{{ form.errors.password }}</p></div>
            <div><label for="np2" class="field-label">Confirm new password</label><input id="np2" v-model="form.password_confirmation" type="password" class="field" autocomplete="new-password" /></div>
            <button class="btn btn-primary" :disabled="form.processing">Change password</button>
        </form>
        <section class="card space-y-3 p-5">
            <h2 class="font-serif text-xl">Two-factor authentication</h2>
            <p class="text-sm">Status: <strong class="text-success">enabled</strong> (mandatory). Unused recovery codes: <strong>{{ recoveryRemaining }}</strong>.</p>
            <button type="button" class="btn btn-ghost" @click="regen">Generate new recovery codes</button>
            <p class="text-sm text-ink-muted">Lost your phone? Ask a security administrator to reset your 2FA; you will re-enrol at your next sign-in.</p>
            <h2 class="pt-4 font-serif text-xl">Your approved networks</h2>
            <ul class="text-sm"><li v-for="n in networks" :key="n.cidr"><code>{{ n.cidr }}</code> · {{ n.label }}</li><li v-if="!networks.length" class="text-ink-muted">Institution-wide networks apply.</li></ul>
        </section>
    </div>
</template>
