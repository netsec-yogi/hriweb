<script setup lang="ts">
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import type { SharedProps } from '@/types';
interface E { url: string; path: string; alt: string; width: number; height: number; uploaded_at: string; uploaded_by?: string }
const props = defineProps<{ current: E | null; history: E[] }>();
const p = usePage<SharedProps>().props.admin!.prefix;
const upload = useForm<{ file: File | null; alt: string }>({ file: null, alt: props.current?.alt ?? 'Harish-Chandra Research Institute emblem' });
const alt = useForm({ alt: props.current?.alt ?? '' });
const preview = (e: Event) => {
    upload.file = (e.target as HTMLInputElement).files?.[0] ?? null;
};
const submit = () => upload.post(`${p}/branding/emblem`, { forceFormData: true, preserveScroll: true, onSuccess: () => upload.reset('file') });
const restore = (h: E) => router.post(`${p}/branding/emblem/restore`, { path: h.path }, { preserveScroll: true });
const remove = () => window.confirm('Remove the emblem and show the placeholder monogram?') && router.delete(`${p}/branding/emblem`, { preserveScroll: true });
const when = (s: string) => new Date(s).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' });
</script>

<template>
    <Head title="Official emblem · HRI Admin" />
    <h1 class="font-serif text-3xl">Official emblem</h1>
    <p class="mt-2 max-w-2xl text-sm text-ink-muted">
        The emblem appears in the header and footer of every page, in search-engine structured data and in social-media previews. Changes go live immediately and are recorded in the audit log.
    </p>

    <section class="card mt-6 grid gap-6 p-5 md:grid-cols-2" aria-labelledby="cur">
        <div>
            <h2 id="cur" class="font-serif text-xl">Current emblem</h2>
            <div v-if="current" class="mt-3 flex flex-wrap items-center gap-6">
                <div class="border border-rule bg-white p-3"><img :src="current.url" :alt="current.alt" class="h-24 w-auto" /></div>
                <div class="rounded-sm bg-ink p-3"><img :src="current.url" alt="" class="h-11 w-auto rounded-sm bg-white/95 p-0.5" /></div>
            </div>
            <p v-else class="mt-3 text-sm">No emblem uploaded — the placeholder monogram is shown.</p>
            <p v-if="current" class="mt-2 text-xs text-ink-muted">{{ current.width }}×{{ current.height }} px · {{ when(current.uploaded_at) }}<template v-if="current.uploaded_by"> · {{ current.uploaded_by }}</template></p>
            <form v-if="current" class="mt-4 flex items-end gap-2" @submit.prevent="alt.put(`${p}/branding`, { preserveScroll: true })">
                <div class="grow"><label for="alt2" class="field-label">Alternative text</label><input id="alt2" v-model="alt.alt" class="field" required minlength="3" maxlength="150" /></div>
                <button class="btn btn-ghost" :disabled="alt.processing">Save</button>
            </form>
            <p v-if="alt.errors.alt" class="field-error" role="alert">{{ alt.errors.alt }}</p>
            <button v-if="current" type="button" class="mt-4 text-sm text-alert underline" @click="remove">Remove emblem</button>
        </div>

        <form @submit.prevent="submit" aria-labelledby="up">
            <h2 id="up" class="font-serif text-xl">Upload a new emblem</h2>
            <label for="ef" class="field-label mt-3">Image file (PNG, JPEG or WebP; max 2 MB)</label>
            <input id="ef" type="file" accept=".png,.jpg,.jpeg,.webp" class="field" required aria-describedby="efh" @input="preview" />
            <p id="efh" class="mt-1 text-xs text-ink-muted">Use a transparent PNG at least 256 px tall. SVG is not accepted for security reasons. The image is scanned and re-encoded on the server.</p>
            <p v-if="upload.errors.file" class="field-error" role="alert">{{ upload.errors.file }}</p>
            <label for="alt1" class="field-label mt-3">Alternative text</label>
            <input id="alt1" v-model="upload.alt" class="field" required minlength="3" maxlength="150" />
            <p v-if="upload.errors.alt" class="field-error" role="alert">{{ upload.errors.alt }}</p>
            <button class="btn btn-primary mt-4" :disabled="upload.processing || !upload.file">Upload and publish</button>
            <p class="mt-2 text-xs text-ink-muted">You will be asked to confirm your authenticator code if you have not done so recently.</p>
        </form>
    </section>

    <section v-if="history.length > 1" class="mt-8" aria-labelledby="hist">
        <h2 id="hist" class="font-serif text-xl">Previous emblems</h2>
        <ul class="mt-3 grid gap-4 sm:grid-cols-3 lg:grid-cols-5">
            <li v-for="h in history" :key="h.path" class="card flex flex-col items-center gap-2 p-3 text-center text-xs">
                <img :src="h.url" :alt="h.alt" class="h-16 w-auto" loading="lazy" />
                <span class="text-ink-muted">{{ when(h.uploaded_at) }}</span>
                <span v-if="current?.path === h.path" class="font-medium text-success">Active</span>
                <button v-else type="button" class="link" @click="restore(h)">Restore</button>
            </li>
        </ul>
    </section>
</template>
