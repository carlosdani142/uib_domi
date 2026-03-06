/**
 * Firebase Cloud Messaging Service Worker
 * Maneja notificaciones en segundo plano
 */

// Importar Firebase scripts
importScripts('https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/9.22.0/firebase-messaging-compat.js');

// Configuración de Firebase
const firebaseConfig = {
    apiKey: "YOUR_FIREBASE_API_KEY",
    authDomain: "uib-domi.firebaseapp.com",
    projectId: "uib-domi",
    storageBucket: "uib-domi.appspot.com",
    messagingSenderId: "YOUR_SENDER_ID",
    appId: "YOUR_APP_ID"
};

// Inicializar Firebase
firebase.initializeApp(firebaseConfig);
const messaging = firebase.messaging();

/**
 * Manejar mensajes en segundo plano
 */
messaging.onBackgroundMessage((payload) => {
    console.log('📬 Mensaje en segundo plano:', payload);

    const notificationTitle = payload.notification.title || 'UIB DOMI';
    const notificationOptions = {
        body: payload.notification.body || 'Nueva notificación',
        icon: payload.notification.icon || '/flash3/flash/assets/images/logo-notification.png',
        badge: '/flash3/flash/assets/images/badge.png',
        tag: payload.data?.tag || 'uib-domi-notification',
        requireInteraction: payload.data?.requireInteraction === 'true',
        data: payload.data,
        actions: getNotificationActions(payload.data?.type),
        vibrate: [200, 100, 200],
        timestamp: Date.now()
    };

    return self.registration.showNotification(notificationTitle, notificationOptions);
});

/**
 * Obtener acciones según el tipo de notificación
 */
function getNotificationActions(type) {
    switch (type) {
        case 'new_message':
            return [
                { action: 'reply', title: 'Responder', icon: '/assets/icons/reply.png' },
                { action: 'view', title: 'Ver chat', icon: '/assets/icons/view.png' }
            ];

        case 'tracking_update':
            return [
                { action: 'track', title: 'Ver mapa', icon: '/assets/icons/map.png' },
                { action: 'dismiss', title: 'Cerrar', icon: '/assets/icons/close.png' }
            ];

        case 'order_status':
            return [
                { action: 'view_order', title: 'Ver pedido', icon: '/assets/icons/order.png' },
                { action: 'dismiss', title: 'Cerrar', icon: '/assets/icons/close.png' }
            ];

        default:
            return [
                { action: 'dismiss', title: 'Cerrar', icon: '/assets/icons/close.png' }
            ];
    }
}

/**
 * Manejar click en notificación
 */
self.addEventListener('notificationclick', (event) => {
    console.log('🖱️ Click en notificación:', event);

    event.notification.close();

    const action = event.action;
    const data = event.notification.data;

    let url = '/flash3/flash/';

    // Determinar URL según la acción
    switch (action) {
        case 'reply':
        case 'view':
            url = data?.chat_url || `/flash3/flash/pages/order-tracking-live.php?pedido_id=${data?.order_id}`;
            break;

        case 'track':
            url = `/flash3/flash/pages/order-tracking-live.php?pedido_id=${data?.order_id}`;
            break;

        case 'view_order':
            url = `/flash3/flash/pages/order-details.php?pedido_id=${data?.order_id}`;
            break;

        case 'dismiss':
            return; // No hacer nada

        default:
            // Click en el cuerpo de la notificación
            if (data?.url) {
                url = data.url;
            } else if (data?.order_id) {
                url = `/flash3/flash/pages/order-tracking-live.php?pedido_id=${data.order_id}`;
            }
    }

    // Abrir o enfocar ventana
    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true })
            .then((clientList) => {
                // Buscar si ya hay una ventana abierta con esa URL
                for (let client of clientList) {
                    if (client.url.includes(url) && 'focus' in client) {
                        return client.focus();
                    }
                }

                // Si no hay ventana abierta, abrir una nueva
                if (clients.openWindow) {
                    return clients.openWindow(url);
                }
            })
    );
});

/**
 * Manejar cierre de notificación
 */
self.addEventListener('notificationclose', (event) => {
    console.log('❌ Notificación cerrada:', event.notification.tag);

    // Opcional: Enviar analítica de que se cerró la notificación
    const data = event.notification.data;
    if (data?.analytics_id) {
        fetch('/flash3/flash/api/analytics/notification_closed.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                notification_id: data.analytics_id,
                closed_at: Date.now()
            })
        }).catch(err => console.error('Error al enviar analítica:', err));
    }
});

/**
 * Instalación del Service Worker
 */
self.addEventListener('install', (event) => {
    console.log('⚙️ Service Worker instalado');
    self.skipWaiting();
});

/**
 * Activación del Service Worker
 */
self.addEventListener('activate', (event) => {
    console.log('✅ Service Worker activado');
    event.waitUntil(clients.claim());
});
