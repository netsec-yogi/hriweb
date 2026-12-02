import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import { fileURLToPath } from 'node:url';

export default defineConfig(({ isSsrBuild }) => ({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.ts'],
            ssr: 'resources/js/ssr.ts',
            refresh: true,
        }),
        vue({ template: { transformAssetUrls: { base: null, includeAbsolute: false } } }),
        tailwindcss(),
    ],
    resolve: { alias: { '@': fileURLToPath(new URL('./resources/js', import.meta.url)) } },
    build: {
        // Admin and public bundles are split per page by Inertia's dynamic imports.
        sourcemap: false,
        rollupOptions: isSsrBuild ? {} : { output: { manualChunks: { vue: ['vue', '@inertiajs/vue3'] } } },
    },
    server: { watch: { ignored: ['**/storage/framework/views/**'] } },
}));
