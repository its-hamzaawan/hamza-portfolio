import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import count from './directives/count';
import tilt from './directives/tilt';

// Boots Vue inside the Laravel page and loads resources/js/Pages/<Name>.vue
// for whatever Inertia::render('<Name>') the controller returns.
createInertiaApp({
    title: (title) => (title ? `${title} · Hamza Awan` : 'Hamza Awan · Laravel & PHP Developer'),
    resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .directive('tilt', tilt) // v-tilt: 3D tilt that follows the mouse
            .directive('count', count) // v-count: number counts up when visible
            .mount(el);
    },
    progress: { color: '#38bdf8' },
});
