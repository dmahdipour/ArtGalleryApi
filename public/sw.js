const CACHE_NAME = 'samfonyrang-v2';

const STATIC_ASSETS = [
    '/offline.html',
];

// نصب Service Worker
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(STATIC_ASSETS);
        })
    );

    self.skipWaiting();
});

// فعال‌سازی Service Worker
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames
                    .filter((cacheName) => cacheName !== CACHE_NAME)
                    .map((cacheName) => caches.delete(cacheName))
            );
        })
    );

    self.clients.claim();
});

// مدیریت درخواست‌های صفحات
self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') {
        return;
    }

    const url = new URL(event.request.url);

    if (url.origin !== self.location.origin) {
        return;
    }

    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(async () => {
                return await caches.match('/offline.html');
            })
        );
    }
});

// دریافت Push Notification
self.addEventListener('push', (event) => {
    let payload = {};

    if (event.data) {
        try {
            payload = event.data.json();
        } catch (error) {
            payload = {
                title: 'سمفونی رنگ',
                body: event.data.text(),
            };
        }
    }

    const title = payload.title || 'سمفونی رنگ';

    const options = {
        body: payload.body || 'محتوای جدیدی در سمفونی رنگ منتشر شده است.',
        data: {
            url: payload.url || '/',
        },
        tag: payload.tag || 'samfonyrang-notification',
    };

    event.waitUntil(
        self.registration.showNotification(title, options)
    );
});

// کلیک روی اعلان
self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const targetUrl = new URL(
        event.notification.data?.url || '/',
        self.location.origin
    );

    // اجازه باز کردن فقط آدرس‌های همین دامنه
    if (targetUrl.origin !== self.location.origin) {
        return;
    }

    event.waitUntil(
        self.clients.matchAll({
            type: 'window',
            includeUncontrolled: true,
        }).then((clients) => {
            for (const client of clients) {
                if (client.url.startsWith(self.location.origin)) {
                    return client.navigate(targetUrl.href)
                        .then(() => client.focus());
                }
            }

            return self.clients.openWindow(targetUrl.href);
        })
    );
});
