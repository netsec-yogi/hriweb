<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthCard from '@/Components/Admin/AuthCard.vue';
defineProps<{ reauth?: boolean }>();
const recovery = ref(false);
const form = useForm({ code: '', recovery_code: '' });
const submit = () => form.post(window.location.pathname, { onFinish: () => form.reset() });
</script>

<template>
    <AuthCard :title="reauth ? 'Confirm it’s you' : 'Two-factor authentication'">
        <p class="mt-3 text-sm text-ink-soft">{{ recovery ? 'Enter one of your single-use recovery codes.' : 'Enter the 6-digit code from your authenticator app.' }}</p>
        <form class="mt-6 space-y-4" @submit.prevent="submit">
            <div v-if="!recovery">
                <label for="code" class="field-label">Authentication code</label>
                <input id="code" v-model="form.code" inputmode="numeric" pattern="[0-9 ]*" autocomplete="one-time-code" maxlength="7" class="field text-center font-mono text-2xl tracking-[0.4em]" autofocus required />
            </div>
            <div v-else>
                <label for="rc" class="field-label">Recovery code</label>
                <input id="rc" v-model="form.recovery_code" autocomplete="off" class="field font-mono" required />
            </div>
            <p v-if="form.errors.code" class="field-error" role="alert">{{ form.errors.code }}</p>
            <button type="submit" class="btn btn-primary w-full justify-center" :disabled="form.processing">Verify</button>
        </form>
        <button v-if="!reauth" type="button" class="mt-4 text-sm text-ink-soft underline" @click="recovery = !recovery">{{ recovery ? 'Use authenticator code' : 'Lost your device? Use a recovery code' }}</button>
    </AuthCard>
</template>
