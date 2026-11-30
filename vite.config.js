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
        host: '0.0.0.0', // Permite que Vite acepte conexiones de la red
        hmr: {
            host: '192.168.17.147' // Le dice a Vite cuál es tu IP para actualizaciones en vivo
        }
    }
});
