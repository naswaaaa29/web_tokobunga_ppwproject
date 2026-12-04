import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js', 
                'resources/css/global.css',
                'resources/js/global.js',
                'resources/css/beranda.css',
                'resources/js/beranda.js',
                'resources/css/auth.css',
                'resources/js/auth.js',
                'resources/css/katalog.css',
                'resources/js/katalog.js',
                'resources/css/pemesanan.css',
                'resources/js/pemesanan.js',
                'resources/css/404.css'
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
