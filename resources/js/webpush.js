import axios from 'axios';

export function subscribeToPush() {
    if (!('serviceWorker' in navigator)) return;

    Notification.requestPermission().then(permission => {
        if (permission === 'granted') {
            navigator.serviceWorker.register('/service-worker.js').then(async registration => {
                const subscription = await registration.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: '<VAPID_PUBLIC_KEY>'
                });

                axios.post('/webpush/subscribe', subscription);
            });
        }
    });
}
