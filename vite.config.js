import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/layout-common.css',
                'resources/css/admin-dashboard.css',
                'resources/css/auth.css',
                'resources/css/petani-laporan.css',
                'resources/js/app.js',
                'resources/js/layout-common.js',
                'resources/js/notification-dropdown.js',
                'resources/js/petani-notifications.js',
                'resources/js/admin-dashboard.js',
                'resources/js/admin-pengguna.js',
                'resources/js/admin-log.js',
                'resources/js/auth.js',
                'resources/js/petani-dashboard.js',
                'resources/js/petani-jadwal.js',
                'resources/js/petani-kontrol.js',
                'resources/js/petani-laporan.js',
                'resources/js/penyuluh-binaan.js',
                'resources/js/penyuluh-riwayat.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
