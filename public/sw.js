// Halaman yang butuh login tidak disimpan di cache.
const CACHE = 'simorma-v1';

self.addEventListener('install', (e) => {
    e.waitUntil(caches.open(CACHE).then((c) => c.add('/offline.html')));
    self.skipWaiting();
});

self.addEventListener('activate', (e) => e.waitUntil(self.clients.claim()));

self.addEventListener('fetch', (e) => {
    if (e.request.mode === 'navigate') {
        e.respondWith(fetch(e.request).catch(() => caches.match('/offline.html')));
    }
});

self.addEventListener('push', (e) => {
    const d = e.data ? e.data.json() : {};
    e.waitUntil(self.registration.showNotification(d.judul || 'SIMORMA', {
        body: d.isi || '',
        icon: '/assets/img/logo.png',
        data: { url: d.url || '/' },
    }));
});

self.addEventListener('notificationclick', (e) => {
    e.notification.close();
    e.waitUntil(self.clients.openWindow(e.notification.data.url));
});

e.waitUntil(self.registration.showNotification(d.judul || 'SIMORMA', {
    body: d.isi || '',
    icon: '/assets/img/logo.png',
    vibrate: [200, 100, 200],
    data: { url: d.url || '/' },
}));