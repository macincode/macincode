/* Lightweight event tracking. Safe when analytics is disabled (no-ops). */
(function () {
  window.mcTrack = function (name, params) {
    try { if (window.gtag && window.MC_GA) { window.gtag('event', name, params || {}); } } catch (e) {}
  };
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a') : null;
    if (!a) return;
    var href = a.getAttribute('href') || '';
    if (href.indexOf('mailto:') === 0) mcTrack('click_email', { link: href });
    else if (href.indexOf('tel:') === 0) mcTrack('click_phone', { link: href });
    else if (href.indexOf('calendly.com') > -1) mcTrack('click_book_meeting', { page: location.pathname });
    else if (/estimator\.php/.test(href)) mcTrack('click_estimator', { page: location.pathname });
    else if (/\/contact/.test(href) && a.className.indexOf('btn-default') > -1) mcTrack('click_contact_cta', { page: location.pathname });
  }, true);
})();
