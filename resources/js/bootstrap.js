import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Usamos import.meta.env para leer las variables de Vite
// Si por alguna razón fallan, ponemos valores por defecto para que no se rompa
const reverbKey = import.meta.env.VITE_REVERB_APP_KEY || 'iwvbeblslyhmtfodgnkr';
const reverbHost = import.meta.env.VITE_REVERB_HOST || '127.0.0.1';
const reverbPort = Number(import.meta.env.VITE_REVERB_PORT) || 8081;
const reverbScheme = import.meta.env.VITE_REVERB_SCHEME || 'http';

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: reverbKey,
    wsHost: reverbHost,
    wsPort: reverbPort,
    wssPort: reverbPort,
    forceTLS: reverbScheme === 'https',
    enabledTransports: ['ws', 'wss'],
    authEndpoint: '/broadcasting/auth',
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
        },
    },
});

console.log('✅ Echo inicializado con Reverb:', {
    host: reverbHost,
    port: reverbPort,
    key: reverbKey
});
