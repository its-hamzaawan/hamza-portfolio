import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        // Laravel builds resources/js/app.js (which imports the CSS).
        laravel({ input: 'resources/js/app.js', refresh: true }),
        // Compiles the .vue files.
        vue({ template: { transformAssetUrls: { base: null, includeAbsolute: false } } }),
    ],
});
