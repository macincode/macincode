/* Consent banner. Analytics loads only after the visitor accepts. */
(function () {
  var KEY = 'mc_consent';
  function get() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }
  function set(v) { try { localStorage.setItem(KEY, v); } catch (e) {} }
  function load() {
    if (load.done) return; load.done = true;
    window.gtag('consent', 'update', { analytics_storage: 'granted' });
    if (window.MC_GA) {
      var s = document.createElement('script'); s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(window.MC_GA);
      document.head.appendChild(s);
      window.gtag('js', new Date());
      window.gtag('config', window.MC_GA, { anonymize_ip: true });
    }
    if (window.MC_CLARITY) {
      (function (c, l, a, r, i, t, y) { c[a] = c[a] || function () { (c[a].q = c[a].q || []).push(arguments) };
        t = l.createElement(r); t.async = 1; t.src = 'https://www.clarity.ms/tag/' + i; y = l.getElementsByTagName(r)[0]; y.parentNode.insertBefore(t, y);
      })(window, document, 'clarity', 'script', window.MC_CLARITY);
    }
  }
  function banner() {
    var d = document.createElement('div'); d.className = 'mc-consent'; d.setAttribute('role', 'dialog'); d.setAttribute('aria-label', 'Cookie consent');
    d.innerHTML = '<p>We use analytics cookies to understand how the site is used and improve it. See our <a href="privacy-policy.php">Privacy Policy</a>.</p><div><button type="button" data-a="no">Decline</button><button type="button" data-a="yes" class="y">Accept</button></div>';
    d.addEventListener('click', function (e) { var a = e.target.getAttribute && e.target.getAttribute('data-a'); if (!a) return; set(a === 'yes' ? 'granted' : 'denied'); d.remove(); if (a === 'yes') load(); });
    document.body.appendChild(d);
  }
  window.mcConsentReset = function () { set(''); var o = document.querySelector('.mc-consent'); if (o) o.remove(); banner(); };
  document.addEventListener('DOMContentLoaded', function () { var c = get(); if (c === 'granted') load(); else if (!c) banner(); });
})();
