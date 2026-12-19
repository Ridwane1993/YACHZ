import '../css/app.css';
import '../css/store.css';
import '@fontsource/poppins/400.css';
import '@fontsource/poppins/500.css';
import '@fontsource/poppins/600.css';
import '@fontsource/poppins/700.css';
import '@fontsource/poppins/800.css';
import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import AppArrowIcon from './Components/AppArrowIcon.vue';

createInertiaApp({
    title: (title) => title ? `${title} - YACHZ` : 'YACHZ',
    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        return pages[`./Pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) }).component('AppArrowIcon', AppArrowIcon).use(plugin).mount(el);
    },
    progress: { color: '#111111' },
});
