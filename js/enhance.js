/* Small visual enhancements: scroll progress bar and card spotlight. No dependencies. */
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  // scroll progress
  var bar = document.createElement('div'); bar.className = 'mc-progress'; document.body.appendChild(bar);
  var ticking = false;
  function upd() {
    var h = document.documentElement; var max = h.scrollHeight - h.clientHeight;
    bar.style.width = (max > 0 ? Math.min(100, (h.scrollTop / max) * 100) : 0) + '%'; ticking = false;
  }
  window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(upd); } }, { passive: true });
  upd();
  // card spotlight that follows the cursor
  if (reduce || !window.matchMedia('(hover: hover)').matches) return;
  var SEL = '.ent-card,.ent-tile,.ent-client,.ent-feature,.ent-path,.ent-work,.ent-rung,.ent-step,.ent-office,.ent-person';
  document.addEventListener('mousemove', function (e) {
    var el = e.target.closest ? e.target.closest(SEL) : null; if (!el) return;
    var r = el.getBoundingClientRect();
    el.style.setProperty('--mx', (e.clientX - r.left) + 'px'); el.style.setProperty('--my', (e.clientY - r.top) + 'px');
  }, { passive: true });
})();

/* Theme toggle: dark (default) and light. Choice is remembered in this browser. */
(function () {
  var root = document.documentElement;
  function cur() { return root.getAttribute('data-theme') === 'light' ? 'light' : 'dark'; }
  function set(t) {
    root.classList.add('theme-anim');
    root.setAttribute('data-theme', t);
    try { localStorage.setItem('mc_theme', t); } catch (e) {}
    document.querySelectorAll('.theme-toggle').forEach(function (b) { b.setAttribute('aria-label', 'Switch to ' + (t === 'light' ? 'dark' : 'light') + ' theme'); b.setAttribute('title', b.getAttribute('aria-label')); });
    if (window.mcTrack) window.mcTrack('theme_toggle', { theme: t });
    setTimeout(function () { root.classList.remove('theme-anim'); }, 400);
  }
  document.addEventListener('click', function (e) {
    var b = e.target.closest ? e.target.closest('.theme-toggle') : null;
    if (b) set(cur() === 'light' ? 'dark' : 'light');
  });
  document.addEventListener('DOMContentLoaded', function () {
    var t = cur();
    document.querySelectorAll('.theme-toggle').forEach(function (b) { b.setAttribute('aria-label', 'Switch to ' + (t === 'light' ? 'dark' : 'light') + ' theme'); b.setAttribute('title', b.getAttribute('aria-label')); });
  });
})();
