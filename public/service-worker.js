const CACHE_NAME = 'sac-pwa-shell-v10';
const APP_ROOT = new URL('./', self.registration.scope).pathname;
const OFFLINE_URL = new URL('offline.html', self.registration.scope).pathname;
const BRAND_URL = new URL('sac-brand.png', self.registration.scope).pathname;
const STATIC_FILES = [OFFLINE_URL, BRAND_URL];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_FILES)));
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => Promise.all(
            keys.filter((key) => (key.startsWith('asc-pwa-shell-') || key.startsWith('sac-pwa-shell-')) && key !== CACHE_NAME)
                .map((key) => caches.delete(key))
        )).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);
    if (request.method !== 'GET' || url.origin !== self.location.origin) return;

    // Não armazena páginas autenticadas, formulários, documentos nem dados dos clientes.
    if (request.mode === 'navigate' && url.pathname.startsWith(APP_ROOT)) {
        event.respondWith(fetch(request).catch(async () => {
            const offline = await caches.match(OFFLINE_URL);
            return offline || Response.error();
        }));
    }
});
