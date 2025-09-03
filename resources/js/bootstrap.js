import axios from 'axios';
import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

window.Echo = new Echo({
    broadcaster: "pusher",
    key: import.meta.env.VITE_PUSHER_APP_KEY,   // ✅ must start with VITE_
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
    wsHost: window.location.hostname,
    wsPort: 6001, 
    wssPort: 6001,
    enabledTransports: ['ws', 'wss'],
    authEndpoint: `${import.meta.env.VITE_RNFI_API}/broadcasting/auth`, // ✅ now VITE_
    auth: {
        headers: {
            Authorization: "Bearer " + apiToken,
        },
    },
});
