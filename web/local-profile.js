// Standalone (no WordPress) mode for the MMPT app.
//
// In WordPress, the plugin gives the app a logged-in user and saves the
// profile through /wp-json/mmpt/v1/profile. Here there is no server, so this
// file stands in for both: it treats the browser as the "account" and keeps
// the same profile (macros + meal plan) in localStorage. app.js is unchanged.
(function () {
  var script = document.currentScript;
  var KEY = (script && script.dataset.storageKey) || 'mmpt-profile';

  function read() {
    try { return JSON.parse(localStorage.getItem(KEY)) || {}; } catch (_) { return {}; }
  }

  window.mmptData = {
    user: { id: 0, name: 'this device', email: '' },
    profile: read(),
    nonce: 'local',
    logoutUrl: '#',
  };

  var realFetch = window.fetch ? window.fetch.bind(window) : null;
  window.fetch = function (url, opts) {
    if (typeof url === 'string' && url.indexOf('/wp-json/mmpt/v1/profile') !== -1) {
      if (opts && String(opts.method).toUpperCase() === 'POST' && typeof opts.body === 'string') {
        try { localStorage.setItem(KEY, opts.body); } catch (_) {}
      }
      return Promise.resolve(new Response(JSON.stringify(read()), {
        status: 200, headers: { 'Content-Type': 'application/json' },
      }));
    }
    return realFetch(url, opts);
  };

  document.addEventListener('DOMContentLoaded', function () {
    var who = document.querySelector('.settings-logged-in-as');
    if (who) who.textContent = 'Your macros and meal plan are saved in this browser on this device.';
    var logout = document.querySelector('.settings-logout-btn');
    if (logout) {
      logout.textContent = 'Clear saved data';
      logout.setAttribute('onclick', '');
      logout.addEventListener('click', function () {
        if (window.confirm('Clear your saved macros and meal plan from this browser?')) {
          localStorage.removeItem(KEY);
          window.location.reload();
        }
      });
    }
    var banner = document.getElementById('saved-banner');
    if (banner) banner.textContent = '✅ Macros saved on this device!';
  });
})();
