/* Service worker FoodSave: membuat aplikasi bisa di-install, halaman offline, dan menerima notifikasi */
const CACHE = 'foodsave-v1';
const OFFLINE_URL = '/offline.html';

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE).then((c) => c.addAll([OFFLINE_URL, '/icons/icon-192.png'])));
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    // Halaman: selalu ambil dari server (data harus terbaru), tampilkan halaman offline jika tidak ada koneksi
    if (req.mode === 'navigate') {
        event.respondWith(fetch(req).catch(() => caches.match(OFFLINE_URL)));
        return;
    }

    // Aset build (css/js/ikon): cache dulu agar cepat
    const url = new URL(req.url);
    if (url.origin === location.origin && (url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/'))) {
        event.respondWith(
            caches.match(req).then((hit) => hit || fetch(req).then((res) => {
                const copy = res.clone();
                caches.open(CACHE).then((c) => c.put(req, copy));
                return res;
            }))
        );
    }
});

self.addEventListener('push', (event) => {
    let data = {};
    try { data = event.data ? event.data.json() : {}; } catch (e) { data = { body: event.data && event.data.text() }; }

    event.waitUntil(self.registration.showNotification(data.title || 'FoodSave', {
        body: data.body || 'Ada makanan yang perlu diperhatikan.',
        icon: '/icons/icon-192.png',
        badge: '/icons/icon-192.png',
        data: { url: data.url || '/pengingat' },
        tag: 'foodsave-reminder',
        renotify: true,
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const target = new URL(event.notification.data?.url || '/pengingat', self.location.origin).href;

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((wins) => {
            const open = wins.find((w) => w.url.startsWith(self.location.origin));
            if (open) {
                open.navigate(target);
                return open.focus();
            }
            return clients.openWindow(target);
        })
    );
});
