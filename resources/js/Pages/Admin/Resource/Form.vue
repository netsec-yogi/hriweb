<script setup lang="ts">
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import FieldInput, { type FieldDef } from '@/Components/Admin/FieldInput.vue';
import SectionBuilder from '@/Components/Admin/SectionBuilder.vue';
import WorkflowPanel from '@/Components/Admin/WorkflowPanel.vue';
import { provideMediaMap, type MediaMap } from '@/Components/Admin/media-map';
import type { SharedProps } from '@/types';

const props = defineProps<{
    resource: { key: string; label: string; singular: string; workflow: boolean; can: { edit: boolean; delete: boolean } };
    fields: Record<string, FieldDef>; sectionTypes: Record<string, { label: string; fields: Record<string, FieldDef> }> | null;
    record: Record<string, any>; workflow: any; media: MediaMap;
}>();
provideMediaMap(props.media);
const index = `${usePage<SharedProps>().props.admin!.prefix}/content/${props.resource.key}`;
const base = props.record.id ? `${index}/${props.record.id}` : index;

const initial = Object.fromEntries(Object.entries(props.fields).map(([k, f]) => [k, props.record[k] ?? (f.type === 'sections' ? [] : f.type === 'seo' ? {} : f.type === 'gallery' ? [] : f.type === 'boolean' ? (k === 'is_public') : f.type === 'select' && f.options ? Object.keys(f.options)[0] ?? null : null)]));
const form = useForm(initial);
const save = () => (props.record.id ? form.put(base, { preserveScroll: true }) : form.post(index));
const destroy = () => confirm(`Delete this ${props.resource.singular.toLowerCase()}? This cannot be undone.`) && router.delete(base);
const sectionErrors = () => form.errors as Record<string, string>;
</script>

<template>
    <Head :title="`${record.id ? 'Edit' : 'New'} ${resource.singular} · HRI Admin`" />
    <p class="text-sm"><Link :href="index" class="link">{{ resource.label }}</Link></p>
    <h1 class="mt-1 font-serif text-3xl">{{ record.id ? (record.title || record.name || record.reference_no || `Edit ${resource.singular}`) : `New ${resource.singular.toLowerCase()}` }}</h1>
    <div class="mt-6 grid gap-8 xl:grid-cols-[1fr_22rem]">
        <form class="space-y-6" novalidate @submit.prevent="save">
            <fieldset :disabled="!resource.can.edit" class="card grid gap-5 p-5 md:grid-cols-2">
                <legend class="sr-only">Details</legend>
                <template v-for="(f, k) in fields" :key="k">
                    <div v-if="f.type === 'sections'" class="md:col-span-2">
                        <h2 class="mb-3 font-serif text-xl">{{ f.label }}</h2>
                        <p v-if="form.errors.sections" class="field-error" role="alert">{{ form.errors.sections }}</p>
                        <SectionBuilder v-model="form[k]" :types="sectionTypes!" :errors="sectionErrors()" />
                    </div>
                    <fieldset v-else-if="f.type === 'seo'" class="grid gap-3 border border-rule p-4 md:col-span-2">
                        <legend class="px-1 text-sm font-semibold">{{ f.label }}</legend>
                        <FieldInput :id="`${k}-d`" v-model="form[k].description" :field="{ type: 'textarea', label: 'Search description (max 300 characters)' }" />
                        <FieldInput :id="`${k}-i`" v-model="form[k].og_image" :field="{ type: 'image', label: 'Social sharing image (optional; defaults to the first image on the page)', category: 'homepage' }" />
                        <FieldInput :id="`${k}-n`" v-model="form[k].noindex" :field="{ type: 'boolean', label: 'Hide from search engines' }" />
                    </fieldset>
                    <FieldInput v-else :id="`f-${k}`" v-model="form[k]" :field="f" :error="form.errors[k]"
                        :class="['html', 'textarea', 'image', 'gallery'].includes(f.type) || k === 'title' ? 'md:col-span-2' : ''" />
                </template>
            </fieldset>
            <div v-if="resource.can.edit" class="flex flex-wrap items-center gap-3">
                <button type="submit" class="btn btn-primary" :disabled="form.processing">{{ record.id ? 'Save changes' : 'Create' }}</button>
                <a v-if="record.id && resource.key === 'pages'" :href="`${base}/preview`" target="_blank" class="btn btn-ghost">Preview</a>
                <span v-if="form.isDirty" class="text-sm text-ink-muted">Unsaved changes</span>
                <button v-if="record.id && resource.can.delete" type="button" class="btn btn-danger ml-auto" @click="destroy">Delete</button>
            </div>
            <p v-if="Object.keys(form.errors).length" class="field-error" role="alert">Please correct the highlighted fields.</p>
        </form>
        <WorkflowPanel v-if="workflow" :base="base" :wf="workflow" />
    </div>
</template>
