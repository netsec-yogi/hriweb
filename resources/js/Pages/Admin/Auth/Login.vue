<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import AuthCard from '@/Components/Admin/AuthCard.vue';
defineProps<{ status?: string | null }>();
const form = useForm({ email: '', password: '' });
const submit = () => form.post(window.location.pathname, { onFinish: () => form.reset('password') });
</script>

<template>
    <AuthCard title="Sign in">
        <p v-if="status" class="mt-4 border-l-4 border-gold bg-paper-deep px-3 py-2 text-sm" role="status">{{ status }}</p>
        <form class="mt-6 space-y-4" novalidate @submit.prevent="submit">
            <div>
                <label for="email" class="field-label">Official e-mail</label>
                <input id="email" v-model="form.email" type="email" class="field" autocomplete="username" required :aria-invalid="!!form.errors.email" aria-describedby="email-err" />
                <p v-if="form.errors.email" id="email-err" class="field-error" role="alert">{{ form.errors.email }}</p>
            </div>
            <div>
                <label for="password" class="field-label">Password</label>
                <input id="password" v-model="form.password" type="password" class="field" autocomplete="current-password" required />
            </div>
            <button type="submit" class="btn btn-primary w-full justify-center" :disabled="form.processing">Continue</button>
        </form>
    </AuthCard>
</template>
