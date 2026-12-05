/*
 * WebTas service worker. Built by vite.config.js, which fills in the cache
 * name and the list of files to precache.
 *
 * Only the app's own files are cached. API calls and anything outside the
 * app's folder go straight to the network and are never stored.
 */
const CACHE = "webtas-7c4e8278f54f";
const PRECACHE = ["./","assets/Framework7Icons-Regular-Db9RwDq_.woff2","assets/index-C_nShuZK.js","assets/index-CteaH8tx.css","assets/logo-CpdfOcRW.png","icons/128x128.png","icons/144x144.png","icons/152x152.png","icons/192x192.png","icons/256x256.png","icons/512x512.png","icons/apple-touch-icon.png","icons/favicon.png","manifest.webmanifest"];
const SCOPE = self.registration.scope;

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE)
      .then((cache) => cache.addAll(PRECACHE.map((file) => new URL(file, SCOPE).href)))
      .then(() => self.skipWaiting()),
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(
        keys.filter((key) => key.startsWith('webtas-') && key !== CACHE).map((key) => caches.delete(key)),
      ))
      .then(() => self.clients.claim()),
  );
});

self.addEventListener('fetch', (event) => {
  const { request } = event;

  if (request.method !== 'GET' || !request.url.startsWith(SCOPE)) {
    return;
  }

  // Pages: network first so a new deploy shows up, cached shell when offline.
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request).catch(() => caches.match(new URL('./', SCOPE).href)),
    );
    return;
  }

  // Built assets have hashed names: serve from cache, fall back to network.
  event.respondWith(
    caches.match(request).then((cached) => cached || fetch(request)),
  );
});
