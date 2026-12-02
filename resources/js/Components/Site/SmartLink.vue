<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { isExternal } from '@/format';

const props = defineProps<{ href: string; newTab?: boolean }>();
// Legacy files (PDF etc.) and external links use a normal anchor; internal pages use Inertia navigation.
const plain = computed(() => isExternal(props.href) || /\.[a-z0-9]{2,5}$/i.test(props.href) || props.href.startsWith('#') || props.href.startsWith('mailto:'));
</script>

<template>
    <a v-if="plain" :href="href" :target="newTab || isExternal(href) ? '_blank' : undefined" :rel="isExternal(href) ? 'noopener noreferrer' : undefined">
        <slot /><span v-if="newTab || isExternal(href)" class="sr-only"> (opens in a new tab)</span>
    </a>
    <Link v-else :href="href"><slot /></Link>
</template>
