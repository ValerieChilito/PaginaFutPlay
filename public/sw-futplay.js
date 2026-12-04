const CACHE = 'futplay-movil-v1';

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (evento) => {
    evento.waitUntil(self.clients.claim());
});

self.addEventListener('fetch', (evento) => {
    const peticion = evento.request;

    if (peticion.method !== 'GET' || !peticion.url.startsWith(self.location.origin) || peticion.url.includes('/api/yo') || peticion.url.includes('/api/mis-torneos')) {
        return;
    }

    evento.respondWith(
        fetch(peticion)
            .then((respuesta) => {
                const copia = respuesta.clone();
                caches.open(CACHE).then((cache) => cache.put(peticion, copia));
                return respuesta;
            })
            .catch(() => caches.match(peticion))
    );
});
