import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                'resources/css/features/catalog.css',
                'resources/css/features/my-products.css',
                'resources/css/features/transactions.css',
                'resources/js/features/transactions.js',
                'resources/js/features/my-products.js',
                'resources/css/features/chat.css',
                'resources/js/features/chat.js',
                'resources/js/app.js',
                'resources/js/features/catalog.js',
                'resources/js/features/product-detail.js'
            ],

            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
