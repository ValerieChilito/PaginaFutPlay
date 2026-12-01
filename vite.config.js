import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                // Archivos originales de FutPlay
                'resources/css/estilos.css',
                'resources/css/alertas.css',
                'resources/css/dashboard.css',
                'resources/js/main.js',
                'resources/js/verpassword.js',
                'resources/js/formularios.js',
                'resources/js/auth.js',
                'resources/js/dashboard.js',
                'resources/js/dashboard-organizador.js',
                'resources/js/dashboard-arbitro.js',
                'resources/js/dashboard-entrenador.js',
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
