// Offline support: cache the app files so the app opens without a connection.
// Bump VERSION whenever the app files change (the build script does this).
const VERSION = '39a84f9d94cd';
const CACHE = 'mmpt-' + VERSION;
const FILES = [
  "./",
  "assets/app-chef.js",
  "assets/app.js",
  "assets/lifetime-hwol-k.png",
  "assets/lt-fonts/LTSans-Regular.otf",
  "assets/lt-fonts/LTSans-Semibold.otf",
  "assets/lt-fonts/LTSerif-Book.otf",
  "assets/lt-fonts/LTSerif-Semibold.otf",
  "assets/lt-icon-313131.png",
  "chef.html",
  "desktop.css",
  "icons/icon-192.png",
  "icons/icon-512.png",
  "index.html",
  "lifetime.html",
  "local-profile.js",
  "manifest.webmanifest"
];

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(CACHE).then((c) => c.addAll(FILES)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys()
      .then((keys) => Promise.all(keys.filter((k) => k.startsWith('mmpt-') && k !== CACHE).map((k) => caches.delete(k))))
      .then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (e) => {
  const url = new URL(e.request.url);
  if (e.request.method !== 'GET' || url.origin !== self.location.origin) return; // recipe photos etc. go to the network
  e.respondWith(caches.match(e.request, { ignoreSearch: true }).then((hit) => hit || fetch(e.request)));
});
