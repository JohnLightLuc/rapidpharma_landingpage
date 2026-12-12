// RapidPharma · service worker (hors ligne)
const VERSION = 'rp-landing-v5';
const PRECACHE = ['/', '/offline', '/manifest.webmanifest', '/assets/css/landing.css', '/assets/js/landing.js', '/assets/js/site.js', '/favicon-32x32.png', '/mentions-legales',
  '/assets/img/logo-horizontal.png', '/assets/img/symbole.png', '/assets/icons/icon-192.png'];

self.addEventListener('install', e => {
  e.waitUntil(caches.open(VERSION).then(c => c.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', e => {
  e.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k !== VERSION).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});

// La copie est faite tout de suite : une fois la réponse lue par la page, clone() échoue.
const keep = (e, key, r) => {
  if (!r.ok || (r.headers.get('Cache-Control') || '').includes('no-store')) return r;
  const copy = r.clone();
  e.waitUntil(caches.open(VERSION).then(c => c.put(key, copy)).catch(() => {}));
  return r;
};

self.addEventListener('fetch', e => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const u = new URL(req.url);
  const own = u.origin === self.location.origin;
  if (own && u.pathname.startsWith('/a-proximite/')) return; // résultats en direct, jamais en cache
  if (!own && u.hostname !== 'fonts.googleapis.com' && u.hostname !== 'fonts.gstatic.com') return; // mesure d'audience, anti-robot : jamais en cache

  // Pages : réseau d'abord, puis cache (sans tenir compte de ?source=pwa…), puis page hors ligne
  if (req.mode === 'navigate') {
    e.respondWith(fetch(req).then(r => keep(e, u.pathname, r))
      .catch(() => caches.match(u.pathname).then(r => r || caches.match('/offline'))));
    return;
  }
  // CSS et JS du site : réseau d'abord, pour que les mises à jour arrivent
  if (own && /\.(css|js)$/.test(u.pathname)) {
    e.respondWith(fetch(req).then(r => keep(e, req, r)).catch(() => caches.match(req).then(r => r || Response.error())));
    return;
  }
  // Images et polices : cache d'abord
  e.respondWith(caches.match(req).then(hit => hit || fetch(req).then(r => keep(e, req, r))));
});
