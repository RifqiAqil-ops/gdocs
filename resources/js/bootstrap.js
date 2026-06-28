import axios from 'axios';
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

// Gunakan APP_URL sebagai base agar authEndpoint benar dari device manapun
const appUrl = import.meta.env.VITE_APP_URL
    || window.location.origin;

window.Echo = new Echo({
    broadcaster:        'reverb',
    key:                import.meta.env.VITE_REVERB_APP_KEY,
    wsHost:             import.meta.env.VITE_REVERB_HOST,
    wsPort:             import.meta.env.VITE_REVERB_PORT    ?? 8080,
    wssPort:            import.meta.env.VITE_REVERB_PORT    ?? 443,
    forceTLS:           (import.meta.env.VITE_REVERB_SCHEME ?? 'http') === 'https',
    enabledTransports:  ['ws', 'wss'],
    disableStats:       true,
    // Auth endpoint pakai URL asal browser agar cookie/session ikut
    authEndpoint:       `${appUrl}/broadcasting/auth`,
});
