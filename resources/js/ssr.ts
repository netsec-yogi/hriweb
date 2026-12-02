import { createSSRApp, h, type DefineComponent } from 'vue';
import { renderToString } from 'vue/server-renderer';
import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import SiteLayout from '@/Layouts/SiteLayout.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

// Server-side rendering for the public site: full HTML for crawlers and first paint.
// Run with `php artisan inertia:start-ssr` (systemd unit in deploy/). Falls back to client rendering if stopped.
createServer((page) =>
    createInertiaApp({
        page,
        render: renderToString,
        title: (title) => title,
        resolve: (name) => {
            const pages = import.meta.glob<DefineComponent>('./Pages/**/*.vue', { eager: true });
            const p = pages[`./Pages/${name}.vue`].default;
            p.layout = p.layout !== undefined ? p.layout : name.startsWith('Admin/Auth/') ? null : name.startsWith('Admin/') ? AdminLayout : SiteLayout;
            return p;
        },
        setup({ App, props, plugin }) {
            return createSSRApp({ render: () => h(App, props) }).use(plugin);
        },
    }),
);
