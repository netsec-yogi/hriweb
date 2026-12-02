<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import { fmtDateTime } from '@/format';
import type { SharedProps } from '@/types';
interface U { id: number; name: string; email: string; roles: string[]; active: boolean; twoFactor: boolean; locked: boolean; lastLogin: string | null; lastIp: string | null }
const props = defineProps<{ users: U[]; roles: string[] }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const form = useForm({ name: '', email: '', roles: [] as string[] });
const edits = Object.fromEntries(props.users.map((u) => [u.id, { roles: [...u.roles], active: u.active }]));
const save = (u: U) => router.put(`${p}/users/${u.id}`, edits[u.id], { preserveScroll: true });
const reset2fa = (u: U) => {
    const reason = prompt(`Reason for resetting two-factor authentication for ${u.name} (recorded in the audit log):`);
    if (reason) router.post(`${p}/users/${u.id}/reset-2fa`, { reason }, { preserveScroll: true });
};
</script>

<template>
    <Head title="Users · HRI Admin" />
    <h1 class="font-serif text-3xl">Users &amp; roles</h1>
    <form class="card mt-6 grid gap-4 p-5 md:grid-cols-4" @submit.prevent="form.post(`${p}/users`, { onSuccess: () => form.reset() })">
        <h2 class="font-serif text-xl md:col-span-4">Invite an administrator</h2>
        <div><label for="un" class="field-label">Name</label><input id="un" v-model="form.name" class="field" required /></div>
        <div><label for="ue" class="field-label">Official e-mail</label><input id="ue" v-model="form.email" type="email" class="field" required /><p v-if="form.errors.email" class="field-error">{{ form.errors.email }}</p></div>
        <fieldset class="md:col-span-2"><legend class="field-label">Roles</legend>
            <div class="flex flex-wrap gap-3 text-sm"><label v-for="r in roles" :key="r" class="flex items-center gap-1"><input v-model="form.roles" type="checkbox" :value="r" class="accent-ink" /> {{ r }}</label></div></fieldset>
        <div class="md:col-span-4"><button class="btn btn-primary" :disabled="form.processing">Create &amp; send set-password e-mail</button></div>
    </form>
    <div class="mt-6 overflow-x-auto border border-rule bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-paper-deep"><tr><th scope="col" class="p-3">User</th><th scope="col" class="p-3">Roles</th><th scope="col" class="p-3">Security</th><th scope="col" class="p-3">Last sign-in</th><th scope="col" class="p-3"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody class="divide-y divide-rule">
                <tr v-for="u in users" :key="u.id" class="align-top">
                    <th scope="row" class="p-3 font-medium">{{ u.name }}<div class="font-normal text-ink-muted">{{ u.email }}</div>
                        <label class="mt-2 flex items-center gap-1 font-normal"><input v-model="edits[u.id].active" type="checkbox" class="accent-ink" /> Active</label></th>
                    <td class="p-3"><div class="flex flex-col gap-1"><label v-for="r in roles" :key="r" class="flex items-center gap-1"><input v-model="edits[u.id].roles" type="checkbox" :value="r" class="accent-ink" /> {{ r }}</label></div></td>
                    <td class="p-3"><span :class="u.twoFactor ? 'text-success' : 'text-alert'">{{ u.twoFactor ? '2FA enrolled' : '2FA not enrolled' }}</span><div v-if="u.locked" class="font-semibold text-alert">Locked</div></td>
                    <td class="p-3">{{ fmtDateTime(u.lastLogin) || 'never' }}<div class="text-ink-muted">{{ u.lastIp }}</div></td>
                    <td class="space-y-2 p-3">
                        <button type="button" class="btn btn-primary px-3 py-1 text-xs" @click="save(u)">Save</button>
                        <button v-if="u.locked" type="button" class="block text-xs underline" @click="router.post(`${p}/users/${u.id}/unlock`, {}, { preserveScroll: true })">Unlock</button>
                        <button v-if="u.twoFactor" type="button" class="block text-xs text-alert underline" @click="reset2fa(u)">Reset 2FA</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
