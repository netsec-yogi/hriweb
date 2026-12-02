<script setup lang="ts">
import type { MediaImg } from '@/types';

/**
 * Responsive library image: AVIF/WebP with a JPEG/PNG fallback, intrinsic size (no layout shift),
 * focal-point cropping for object-cover layouts, and lazy loading unless marked priority.
 */
withDefaults(defineProps<{ media: MediaImg; sizes?: string; priority?: boolean; cover?: boolean; imgClass?: string; caption?: boolean }>(), {
    sizes: '(min-width: 1024px) 50vw, 100vw',
    priority: false,
    cover: false,
    imgClass: '',
    caption: false,
});
</script>

<template>
    <figure v-if="caption && (media.caption || media.credit)" class="m-0">
        <picture>
            <source v-if="media.avif" type="image/avif" :srcset="media.avif" :sizes="sizes" />
            <source v-if="media.webp" type="image/webp" :srcset="media.webp" :sizes="sizes" />
            <img :src="media.src ?? undefined" :srcset="media.srcset ?? undefined" :sizes="media.srcset ? sizes : undefined" :alt="media.alt"
                :width="media.width ?? undefined" :height="media.height ?? undefined" :loading="priority ? 'eager' : 'lazy'" :fetchpriority="priority ? 'high' : undefined"
                decoding="async" :class="imgClass" :style="{ objectPosition: cover ? media.focal : undefined, backgroundColor: media.color ?? undefined }" />
        </picture>
        <figcaption class="mt-2 text-sm text-ink-muted">
            <span v-if="media.caption">{{ media.caption }}</span>
            <span v-if="media.credit" class="block text-xs">{{ media.credit }}</span>
        </figcaption>
    </figure>
    <picture v-else>
        <source v-if="media.avif" type="image/avif" :srcset="media.avif" :sizes="sizes" />
        <source v-if="media.webp" type="image/webp" :srcset="media.webp" :sizes="sizes" />
        <img :src="media.src ?? undefined" :srcset="media.srcset ?? undefined" :sizes="media.srcset ? sizes : undefined" :alt="media.alt"
            :width="media.width ?? undefined" :height="media.height ?? undefined" :loading="priority ? 'eager' : 'lazy'" :fetchpriority="priority ? 'high' : undefined"
            decoding="async" :class="imgClass" :style="{ objectPosition: cover ? media.focal : undefined, backgroundColor: media.color ?? undefined }" />
    </picture>
</template>
