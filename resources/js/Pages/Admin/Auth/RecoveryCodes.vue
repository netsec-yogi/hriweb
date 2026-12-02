<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import AuthCard from '@/Components/Admin/AuthCard.vue';
defineProps<{ codes: string[] }>();
const prefix = '/' + (usePage().url.split('/')[1] ?? '');
</script>

<template>
    <AuthCard title="Recovery codes">
        <template v-if="codes.length">
            <p class="mt-3 text-sm text-ink-soft">Store these single-use codes somewhere safe and offline (e.g. a sealed envelope with the IT officer). Each code works once if you lose your device. <strong>They will not be shown again.</strong></p>
            <ul class="mt-4 grid grid-cols-2 gap-2 bg-paper-deep p-4 font-mono text-sm"><li v-for="c in codes" :key="c">{{ c }}</li></ul>
        </template>
        <p v-else class="mt-3 text-sm text-ink-soft">Recovery codes are only displayed once, right after they are generated. You can generate a new set from “My account”.</p>
        <Link :href="prefix" class="btn btn-primary mt-6 w-full justify-center">Continue to the dashboard</Link>
    </AuthCard>
</template>
