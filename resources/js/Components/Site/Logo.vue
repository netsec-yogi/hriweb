<script setup lang="ts">
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { SharedProps } from '@/types';
defineProps<{ inverse?: boolean }>();
// Official emblem is managed in Admin → Official emblem; falls back to the placeholder monogram.
const emblem = computed(() => usePage<SharedProps>().props.site?.emblem ?? null);
</script>

<template>
    <span class="flex min-w-0 max-w-full items-center gap-2 sm:gap-3">
        <img
            v-if="emblem"
            :src="emblem.url"
            :alt="emblem.alt"
            :width="Math.round((emblem.width * 44) / emblem.height)"
            height="44"
            class="h-9 w-auto shrink-0 sm:h-11"
            :class="inverse ? 'rounded-sm bg-white/95 p-0.5' : ''"
            decoding="async"
            fetchpriority="high"
        />
        <svg v-else viewBox="0 0 48 48" class="h-9 w-9 shrink-0 sm:h-11 sm:w-11" aria-hidden="true">
            <rect width="48" height="48" rx="2" :fill="inverse ? '#faf8f3' : '#14213d'" />
            <path d="M8 34 A16 16 0 0 1 40 34 M16 34 A8 8 0 0 1 32 34 M20 34 A4 4 0 0 1 28 34" fill="none" stroke="#d9a441" stroke-width="2" />
            <line x1="6" y1="34.5" x2="42" y2="34.5" :stroke="inverse ? '#14213d' : '#faf8f3'" stroke-width="1.5" />
        </svg>
        <span class="min-w-0 leading-tight sm:whitespace-nowrap">
            <span class="block font-serif text-[clamp(0.9rem,3.6vw,1rem)] font-semibold tracking-tight text-balance sm:text-lg 2xl:text-xl" :class="inverse ? 'text-white' : 'text-ink'"><template v-if="inverse">Harish-Chandra Research Institute</template><template v-else><abbr title="Harish-Chandra Research Institute" class="no-underline sm:hidden" aria-hidden="true">HRI</abbr><span class="sr-only">Harish-Chandra Research Institute</span><span class="hidden sm:inline" aria-hidden="true">Harish-Chandra Research Institute</span></template></span>
            <span class="mt-0.5 block text-[0.7rem] sm:text-xs" :class="inverse ? 'text-[#c8cfdd]' : 'text-ink-muted'" lang="hi">हरीश-चंद्र अनुसंधान संस्थान · Prayagraj</span>
        </span>
    </span>
</template>
