<script setup lang="ts">
/**
 * Farey tessellation of the hyperbolic upper half-plane: geodesics between Farey neighbours p/q, r/s
 * (|ps − qr| = 1) are semicircles. The tiling is invariant under the modular group SL(2,ℤ), the arena of
 * modular forms and of Harish-Chandra's harmonic analysis. Pure SVG, computed once, no runtime animation.
 */
const props = withDefaults(defineProps<{ depth?: number; width?: number; height?: number }>(), { depth: 7, width: 1200, height: 520 });
type F = [number, number];
const arcs: { x1: number; x2: number; level: number }[] = [];
const walk = (a: F, b: F, level: number) => {
    if (level > props.depth) return;
    arcs.push({ x1: a[0] / a[1], x2: b[0] / b[1], level });
    const m: F = [a[0] + b[0], a[1] + b[1]];
    walk(a, m, level + 1);
    walk(m, b, level + 1);
};
// Three unit intervals so the pattern fills a wide banner.
for (let k = -1; k <= 1; k++) walk([k, 1], [k + 1, 1], 0);
const sx = (x: number) => ((x + 1) / 3) * props.width;
const path = (a: { x1: number; x2: number }) => {
    const r = Math.abs(sx(a.x2) - sx(a.x1)) / 2;
    return `M${sx(a.x1).toFixed(1)},${props.height} A${r.toFixed(1)},${r.toFixed(1)} 0 0 1 ${sx(a.x2).toFixed(1)},${props.height}`;
};
</script>

<template>
    <svg :viewBox="`0 0 ${width} ${height}`" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false" class="pointer-events-none">
        <g fill="none" stroke="currentColor" stroke-linecap="round">
            <path v-for="(a, i) in arcs" :key="i" :d="path(a)" :stroke-width="(1.6 - a.level * 0.18).toFixed(2)" :opacity="(0.7 - a.level * 0.08).toFixed(2)" />
        </g>
        <line x1="0" :y1="height - 0.5" :x2="width" :y2="height - 0.5" stroke="currentColor" stroke-width="1" opacity="0.6" />
    </svg>
</template>
