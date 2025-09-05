import '../css/app.css';
import './bootstrap';
// import Toast from 'vue3-toastify';
// import 'vue3-toastify/dist/index.css';
import EasyDataTable from 'vue3-easy-data-table'
import 'vue3-easy-data-table/dist/style.css'
import { OhVueIcon, addIcons } from "oh-vue-icons";
import { BiPersonVideo2, IoNotificationsSharp } from "oh-vue-icons/icons";

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

addIcons(BiPersonVideo2, IoNotificationsSharp);
const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            // .use(Toast)
            .component("v-icon", OhVueIcon)
            .component('EasyDataTable', EasyDataTable)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
