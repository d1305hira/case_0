import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/common.css',
                'resources/css/profile.css',
                'resources/css/top.css',
                'resources/css/contact.css',
                'resources/css/contactConfirm.css',
                'resources/css/contactComp.css',
                'resources/css/products.css',
                'resources/js/app.js',
                'resources/css/admin.css',
            ],
            refresh: true,
        }),
    ],
});