<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import PageHeader from '@/Components/Site/PageHeader.vue';
import type { Seo } from '@/types';
const props = defineProps<{ people: { name: string; phone: string; phone2: string | null; room: string | null }[]; q: string; seo: Seo }>();
const term = ref(props.q);
</script>

<template>
    <PageHeader title="Telephone Directory" eyebrow="Contact" :crumbs="seo.breadcrumbs" />
    <div class="container-hri py-10">
        <form role="search" class="mb-6 flex max-w-lg items-end gap-2" @submit.prevent="router.get('/tele-directory/', { q: term }, { preserveState: true })">
            <div class="grow"><label for="dq" class="field-label">Name</label><input id="dq" v-model="term" type="search" class="field" /></div>
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
        <div class="overflow-x-auto border border-rule bg-white">
            <table class="w-full text-left text-sm">
                <caption class="sr-only">Office telephone numbers</caption>
                <thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Name</th><th scope="col" class="p-3">Office</th><th scope="col" class="p-3">Telephone</th></tr></thead>
                <tbody class="divide-y divide-rule">
                    <tr v-for="(p, i) in people" :key="i"><th scope="row" class="p-3 font-medium">{{ p.name }}</th><td class="p-3">{{ p.room }}</td><td class="p-3">{{ p.phone }}<template v-if="p.phone2">, {{ p.phone2 }}</template></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
