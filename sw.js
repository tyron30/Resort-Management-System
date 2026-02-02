const CACHE_NAME = 'resort-management-v1';
const urlsToCache = [
  '/',
  '/dashboard.php',
  '/rooms.php',
  '/guests.php',
  '/bookings.php',
  '/payments.php',
  '/staff.php',
  '/reports.php',
  '/api/get_room.php',
  '/api/get_staff.php',
  '/api/get_guest.php',
  '/api/get_payment.php',
  '/api/check_availability.php',
  '/assets/css/style.css',
  '/assets/images/resort-bg.jpg',
  'https://cdn.tailwindcss.com',
  'https://cdn.jsdelivr.net/npm/chart.js',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css'
];

// Install event - cache resources
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        return cache.addAll(urlsToCache);
      })
  );
});

// Fetch event - serve from cache when offline
self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => {
        // Return cached version or fetch from network
        return response || fetch(event.request);
      })
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheName !== CACHE_NAME) {
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});
