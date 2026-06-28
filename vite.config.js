import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
    server: {
        // 0.0.0.0 agar dev server bisa diakses dari HP via IP LAN
        host: '0.0.0.0',
        port: 5173,
        // CORS agar semua origin (termasuk IP LAN) bisa load asset
        cors: true,
        // HMR pakai IP server agar hot-reload juga jalan di HP
        hmr: {
            host: '10.20.30.173',
        },
    },
});
