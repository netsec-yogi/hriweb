<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import SmartLink from './SmartLink.vue';
import type { MenuItem } from '@/types';

/**
 * Disclosure-pattern navigation (WAI-ARIA APG): top-level buttons toggle panels; Escape closes and
 * returns focus; no hover-only behaviour, so keyboard, touch and screen-reader users get identical access.
 */
const props = defineProps<{ items: MenuItem[] }>();
const open = ref<number | null>(null);
const root = ref<HTMLElement | null>(null);
const buttons = ref<HTMLButtonElement[]>([]);

const toggle = (i: number) => (open.value = open.value === i ? null : i);
const close = (refocus = false) => {
    if (refocus && open.value !== null) buttons.value[open.value]?.focus();
    open.value = null;
};
const onKey = (e: KeyboardEvent) => e.key === 'Escape' && close(true);
const onDoc = (e: MouseEvent) => root.value && !root.value.contains(e.target as Node) && close();
let off: (() => void) | undefined;
onMounted(() => {
    document.addEventListener('click', onDoc);
    off = router.on('navigate', () => close());
});
onBeforeUnmount(() => {
    document.removeEventListener('click', onDoc);
    off?.();
});
const hasKids = (i: MenuItem) => i.children.length > 0;
const wide = (i: MenuItem) => i.children.some((c) => c.children.length > 0);
</script>

<template>
    <nav ref="root" aria-label="Main" class="hidden xl:block" @keydown="onKey">
        <ul class="flex items-stretch gap-1">
            <li v-for="(item, i) in props.items" :key="item.label" class="relative">
                <template v-if="hasKids(item)">
                    <button :ref="(el) => (buttons[i] = el as HTMLButtonElement)" type="button" class="flex h-full items-center gap-1 px-2.5 py-4 text-[0.92rem] font-medium whitespace-nowrap text-ink hover:text-gold"
                        :aria-expanded="open === i" :aria-controls="`nav-panel-${i}`" @click="toggle(i)">
                        {{ item.label }}
                        <svg class="h-3 w-3 transition-transform" :class="open === i && 'rotate-180'" viewBox="0 0 12 12" aria-hidden="true"><path d="M2 4l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6" /></svg>
                    </button>
                    <div v-show="open === i" :id="`nav-panel-${i}`" class="absolute top-full z-40 border border-rule bg-white shadow-xl"
                        :class="wide(item) ? 'left-1/2 w-[min(56rem,90vw)] -translate-x-1/2 p-6' : 'left-0 w-72 p-3'">
                        <div v-if="wide(item)" class="grid grid-cols-3 gap-x-8 gap-y-2">
                            <div class="col-span-1 space-y-1">
                                <p class="eyebrow mb-2">{{ item.label }}</p>
                                <SmartLink v-for="c in item.children.filter((c) => !c.children.length)" :key="c.label" :href="c.url" :new-tab="c.newTab"
                                    class="block rounded-sm px-2 py-1.5 text-ink hover:bg-paper-deep">{{ c.label }}</SmartLink>
                            </div>
                            <div v-for="c in item.children.filter((c) => c.children.length)" :key="c.label" class="space-y-1">
                                <p class="eyebrow mb-2"><SmartLink :href="c.url" class="hover:underline">{{ c.label }}</SmartLink></p>
                                <SmartLink v-for="g in c.children" :key="g.label" :href="g.url" :new-tab="g.newTab" class="block rounded-sm px-2 py-1.5 text-ink hover:bg-paper-deep">{{ g.label }}</SmartLink>
                            </div>
                        </div>
                        <ul v-else>
                            <li v-for="c in item.children" :key="c.label">
                                <SmartLink :href="c.url" :new-tab="c.newTab" class="block rounded-sm px-3 py-2 text-ink hover:bg-paper-deep">{{ c.label }}</SmartLink>
                            </li>
                        </ul>
                    </div>
                </template>
                <SmartLink v-else :href="item.url" :new-tab="item.newTab" class="flex h-full items-center whitespace-nowrap px-2.5 py-4 text-[0.92rem] font-medium text-ink hover:text-gold">{{ item.label }}</SmartLink>
            </li>
        </ul>
    </nav>
</template>
