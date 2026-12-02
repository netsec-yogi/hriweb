<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import Pagination from '@/Components/Site/Pagination.vue';
import { fileSize } from '@/format';
import type { Paginated, SharedProps } from '@/types';
interface D { id: number; title: string; category: string | null; url: string; mime: string; size: number; scan: string; public: boolean; at: string }
defineProps<{ documents: Paginated<D>; q: string | null; maxKb: number; accept: string }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const form = useForm<{ title: string; category: string; file: File | null; is_public: boolean }>({ title: '', category: '', file: null, is_public: true });
const upload = () => form.post(`${p}/documents`, { forceFormData: true, onSuccess: () => form.reset() });
const del = (d: D) => confirm(`Delete “${d.title}”?`) && router.delete(`${p}/documents/${d.id}`);
const scanClass: Record<string, string> = { clean: 'text-success', infected: 'text-alert', skipped: 'text-gold', pending: 'text-gold' };
</script>

<template>
    <Head title="Documents · HRI Admin" />
    <h1 class="font-serif text-3xl">Documents &amp; downloads</h1>
    <form class="card mt-6 grid gap-4 p-5 md:grid-cols-4" @submit.prevent="upload">
        <div class="md:col-span-2"><label for="dt" class="field-label">Title</label><input id="dt" v-model="form.title" class="field" required /><p v-if="form.errors.title" class="field-error">{{ form.errors.title }}</p></div>
        <div><label for="dc" class="field-label">Category</label><input id="dc" v-model="form.category" class="field" placeholder="e.g. circulars, holidays" /></div>
        <div class="flex items-end"><label class="flex items-center gap-2 text-sm"><input v-model="form.is_public" type="checkbox" class="accent-ink" /> Publicly downloadable</label></div>
        <div class="md:col-span-3">
            <label for="df" class="field-label">File (max {{ Math.round(maxKb / 1024) }} MB)</label>
            <input id="df" type="file" :accept="accept" class="field" required @input="form.file = ($event.target as HTMLInputElement).files?.[0] ?? null" />
            <p v-if="form.errors.file" class="field-error" role="alert">{{ form.errors.file }}</p>
            <p class="mt-1 text-xs text-ink-muted">Files are checked for type and scanned for malware. For accessibility, upload tagged PDFs with selectable text.</p>
        </div>
        <div class="flex items-end"><button class="btn btn-primary" :disabled="form.processing">Upload</button></div>
        <progress v-if="form.progress" :value="form.progress.percentage" max="100" class="md:col-span-4 w-full" />
    </form>
    <div class="mt-6 overflow-x-auto border border-rule bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-paper-deep"><tr><th scope="col" class="p-3">Title</th><th scope="col" class="p-3">Category</th><th scope="col" class="p-3">Size</th><th scope="col" class="p-3">Scan</th><th scope="col" class="p-3">Uploaded</th><th scope="col" class="p-3"><span class="sr-only">Actions</span></th></tr></thead>
            <tbody class="divide-y divide-rule">
                <tr v-for="d in documents.data" :key="d.id">
                    <td class="p-3"><a :href="d.url" class="link" target="_blank">{{ d.title }}</a><span v-if="!d.public" class="ml-2 text-xs text-ink-muted">(private)</span></td>
                    <td class="p-3">{{ d.category }}</td><td class="p-3">{{ fileSize(d.size) }}</td>
                    <td class="p-3 font-medium" :class="scanClass[d.scan]">{{ d.scan }}</td><td class="p-3">{{ d.at }}</td>
                    <td class="p-3 text-right"><button type="button" class="text-alert underline" @click="del(d)">Delete</button></td>
                </tr>
            </tbody>
        </table>
    </div>
    <Pagination :links="documents.links" />
</template>
