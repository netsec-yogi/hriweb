<script setup lang="ts">
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import SmartLink from './SmartLink.vue';
import type { MenuItem } from '@/types';

defineProps<{ items: MenuItem[]; quick: MenuItem[] }>();
const open = ref(false);
const btn = ref<HTMLButtonElement | null>(null);
const panel = ref<HTMLElement | null>(null);
const toggle = async () => {
    open.value = !open.value;
    if (open.value) {
        await nextTick();
        panel.value?.querySelector<HTMLElement>('a,button,summary')?.focus();
    }
};
const close = () => {
    if (!open.value) return;
    open.value = false;
    btn.value?.focus();
};
let off: (() => void) | undefined;
onMounted(() => (off = router.on('navigate', () => (open.value = false))));
onBeforeUnmount(() => off?.());
</script>

<template>
    <div class="xl:hidden" @keydown.escape="close">
        <button ref="btn" type="button" class="btn btn-ghost px-3 py-2" :aria-expanded="open" aria-controls="mobile-nav" @click="toggle">
            <svg class="h-5 w-5" viewBox="0 0 20 20" aria-hidden="true"><path :d="open ? 'M4 4l12 12M16 4L4 16' : 'M3 6h14M3 10h14M3 14h14'" stroke="currentColor" stroke-width="1.8" fill="none" /></svg>
            <span class="sr-only">Menu</span>
        </button>
        <div v-show="open" id="mobile-nav" ref="panel" class="absolute inset-x-0 top-full z-50 max-h-[80vh] overflow-y-auto border-t border-rule bg-white shadow-xl">
            <nav aria-label="Main (mobile)" class="container-hri py-4">
                <ul class="divide-y divide-rule">
                    <li v-for="item in items" :key="item.label">
                        <details v-if="item.children.length" class="group">
                            <summary class="flex cursor-pointer list-none items-center justify-between py-3 font-medium text-ink">
                                {{ item.label }}<span aria-hidden="true" class="text-gold group-open:rotate-45 transition-transform">+</span>
                            </summary>
                            <ul class="pb-3 pl-3">
                                <li v-for="c in item.children" :key="c.label">
                                    <SmartLink :href="c.url" :new-tab="c.newTab" class="block py-2 text-ink-soft">{{ c.label }}</SmartLink>
                                    <ul v-if="c.children.length" class="border-l border-rule pl-3">
                                        <li v-for="g in c.children" :key="g.label"><SmartLink :href="g.url" class="block py-1.5 text-sm text-ink-soft">{{ g.label }}</SmartLink></li>
                                    </ul>
                                </li>
                            </ul>
                        </details>
                        <SmartLink v-else :href="item.url" :new-tab="item.newTab" class="block py-3 font-medium text-ink">{{ item.label }}</SmartLink>
                    </li>
                </ul>
                <p class="eyebrow mt-6 mb-2">Quick links</p>
                <ul class="grid grid-cols-2 gap-x-4 gap-y-1 text-sm">
                    <li v-for="q in quick" :key="q.label"><SmartLink :href="q.url" :new-tab="q.newTab" class="block py-1 text-ink-soft">{{ q.label }}</SmartLink></li>
                </ul>
            </nav>
        </div>
    </div>
</template>
