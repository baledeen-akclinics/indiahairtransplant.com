/* =========================================================
   BLOG SINGLE — blog-single.js
   Handles: TOC toggle, TOC active highlight, FAQ accordion
   Load with: <script defer src="/assets/blog-single.js"></script>
========================================================= */

/* TOC TOGGLE */
(function () {
  var btn  = document.getElementById('tocToggle');
  var body = document.getElementById('tocBody');
  if (!btn || !body) return;
  var setState = function (open) {
    body.style.display = open ? '' : 'none';
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    var tn = btn.childNodes[0];
    if (tn && tn.nodeType === 3) tn.nodeValue = open ? 'Hide' : 'Show';
    var ic = btn.querySelector('svg path');
    if (ic) ic.setAttribute('d', open ? 'M7 14l5-5 5 5H7z' : 'M7 10l5 5 5-5H7z');
  };
  btn.addEventListener('click', function () {
    setState(btn.getAttribute('aria-expanded') !== 'true');
  });
  /* On narrow screens the contents box sits above the article: start it collapsed. */
  if (window.matchMedia && window.matchMedia('(max-width: 1023px)').matches) setState(false);
})();

/* TOC: ACTIVE SECTION, READING PROGRESS, BACK TO TOP */
(function () {
  var toc      = document.querySelector('.bs-toc');
  var links    = Array.from(document.querySelectorAll('.bs-toc-link'));
  var sections = Array.from(document.querySelectorAll('[data-toc]'));
  var article  = document.querySelector('.bs-article');
  if (!toc || !links.length || !sections.length) return;

  var map = {};
  links.forEach(function (a) { map[a.getAttribute('href').replace('#', '')] = a; });

  /* progress bar + back-to-top, added here so post files stay unchanged */
  var bar = document.createElement('div');
  bar.className = 'bs-toc-progress';
  bar.setAttribute('aria-hidden', 'true');
  bar.innerHTML = '<span></span>';
  toc.insertBefore(bar, toc.firstChild);
  var fill = bar.firstChild;

  var top = document.createElement('a');
  top.className = 'bs-toc-top';
  top.href = '#top';
  top.textContent = 'Back to top';
  top.addEventListener('click', function (e) { e.preventDefault(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
  var body = document.getElementById('tocBody') || toc;
  body.appendChild(top);

  var current = null;
  var setActive = function (id) {
    if (id === current) return;
    current = id;
    links.forEach(function (l) { l.classList.remove('is-active'); l.removeAttribute('aria-current'); });
    var el = map[id];
    if (el) { el.classList.add('is-active'); el.setAttribute('aria-current', 'true'); }
  };

  var offset = function () {
    var h = document.querySelector('.header');
    return (h ? h.offsetHeight : 0) + 40;
  };

  var ticking = false;
  var update = function () {
    ticking = false;
    var line = offset();
    var id = sections[0].id;
    for (var i = 0; i < sections.length; i++) {
      if (sections[i].getBoundingClientRect().top - line <= 0) id = sections[i].id; else break;
    }
    setActive(id);
    if (article) {
      var r = article.getBoundingClientRect();
      var total = r.height - window.innerHeight + line;
      var done = Math.min(1, Math.max(0, (line - r.top) / (total > 0 ? total : 1)));
      fill.style.width = (done * 100).toFixed(1) + '%';
    }
  };
  var onScroll = function () { if (!ticking) { ticking = true; window.requestAnimationFrame(update); } };
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  update();

  /* on narrow screens, close the contents box after a link is chosen */
  links.forEach(function (a) {
    a.addEventListener('click', function () {
      var btn = document.getElementById('tocToggle');
      if (btn && window.matchMedia('(max-width: 1023px)').matches && btn.getAttribute('aria-expanded') === 'true') btn.click();
    });
  });
})();

/* FAQ ACCORDION */
(function () {
  var list = document.getElementById('faqList');
  if (!list) return;
  list.addEventListener('click', function (e) {
    var btn = e.target.closest('.bs-faq-q');
    if (!btn) return;
    var item   = btn.closest('.bs-faq-item');
    var ans    = item.querySelector('.bs-faq-a');
    var isOpen = btn.getAttribute('aria-expanded') === 'true';
    list.querySelectorAll('.bs-faq-q[aria-expanded="true"]').forEach(function (q) {
      if (q === btn) return;
      q.setAttribute('aria-expanded', 'false');
      var a = q.closest('.bs-faq-item').querySelector('.bs-faq-a');
      if (a) a.hidden = true;
    });
    btn.setAttribute('aria-expanded', String(!isOpen));
    ans.hidden = isOpen;
  });
})();
