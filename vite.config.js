import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/scss/bootstrap.scss',
                'resources/css/tailwind.css', 
                'resources/css/products.css', 
                'resources/js/app.js'
            ],
            refresh: true,
        }),
    ],
});
