export async function subscribeToPush() {
    if (!('serviceWorker' in navigator)) {
        alert('Service Worker non supporté dans ce navigateur.');
        return;
    }

    try {
        const registration = await navigator.serviceWorker.register('/service-worker.js');
        console.log('Service Worker enregistré', registration);

        // Demande permission pour les notifications
        const permission = await Notification.requestPermission();
        if (permission !== 'granted') {
            alert('Permission de notification refusée');
            return;
        }

        // Abonnement Push
        const subscribeOptions = await registration.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: urlBase64ToUint8Array('VOTRE_CLE_VAPID_PUBLIQUE')
        });

        console.log('Abonnement Push réussi :', subscribeOptions);

        // Envoi au serveur pour sauvegarde
        await fetch('/push/subscribe', {
    method: 'POST',
    body: JSON.stringify(subscribeOptions),
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
});


        alert('Notifications activées avec succès !');
    } catch (err) {
        console.error('Erreur subscription push', err);
    }
}

// Fonction utilitaire pour convertir la clé VAPID
function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/\-/g, '+').replace(/_/g, '/');
    const rawData = window.atob(base64);
    const outputArray = new Uint8Array(rawData.length);
    for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
    }
    return outputArray;
}
