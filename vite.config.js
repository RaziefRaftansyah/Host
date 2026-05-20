import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/pages/portfolio.css',
                'resources/css/pages/dashboard.css',
                'resources/js/app.js',
                'resources/js/pages/portfolio.js',
                'resources/js/pages/dashboard.js',
            ],
            refresh: true,
        }),
    ],
});
