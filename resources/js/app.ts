import '../css/app.css';
import { createApp, h, type DefineComponent } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import SiteLayout from '@/Layouts/SiteLayout.vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';

export const resolveLayout = (name: string, page: DefineComponent) => {
    if (page.layout !== undefined) return page.layout;
    if (name.startsWith('Admin/Auth/')) return null;
    return name.startsWith('Admin/') ? AdminLayout : SiteLayout;
};

createInertiaApp({
    title: (title) => title,
    resolve: async (name) => {
        const pages = import.meta.glob<DefineComponent>('./Pages/**/*.vue');
        const page = (await pages[`./Pages/${name}.vue`]()).default;
        page.layout = resolveLayout(name, page);
        return page;
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).use(plugin).mount(el);
    },
    progress: { color: '#d9a441', showSpinner: false },
});
