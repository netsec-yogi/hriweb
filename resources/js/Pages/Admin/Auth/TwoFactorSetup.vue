<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AuthCard from '@/Components/Admin/AuthCard.vue';
defineProps<{ qr: string; secret: string }>();
const form = useForm({ code: '' });
const submit = () => form.post(window.location.pathname);
</script>

<template>
    <AuthCard title="Set up two-factor authentication">
        <p class="mt-3 text-sm text-ink-soft">Two-factor authentication is mandatory for every administrator. Scan this code with an authenticator app (e.g. Google Authenticator, Microsoft Authenticator, FreeOTP, Aegis).</p>
        <!-- server-generated SVG from bacon/bacon-qr-code: contains only path data -->
        <div class="mx-auto mt-5 w-56 border border-rule p-2" role="img" aria-label="QR code for authenticator enrolment" v-html="qr" />
        <details class="mt-3 text-sm"><summary class="cursor-pointer text-ink-soft underline">Can’t scan? Enter this key manually</summary><p class="mt-2 break-all font-mono text-ink">{{ secret }}</p></details>
        <form class="mt-6 space-y-3" @submit.prevent="submit">
            <label for="code" class="field-label">Enter the 6-digit code shown in the app</label>
            <input id="code" v-model="form.code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" class="field text-center font-mono text-2xl tracking-[0.4em]" required />
            <p v-if="form.errors.code" class="field-error" role="alert">{{ form.errors.code }}</p>
            <button type="submit" class="btn btn-primary w-full justify-center" :disabled="form.processing">Activate</button>
        </form>
    </AuthCard>
</template>
