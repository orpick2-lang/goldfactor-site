(function () {
  var d = document, $ = function (s, r) { return [].slice.call((r || d).querySelectorAll(s)); };
  var small = matchMedia('(max-width: 980px)'), still = matchMedia('(prefers-reduced-motion: reduce)');

  /* mega menu */
  var opens = $('.nav button[aria-controls]');
  function shut(except) {
    opens.forEach(function (b) { if (b !== except) { b.setAttribute('aria-expanded', 'false'); d.getElementById(b.getAttribute('aria-controls')).hidden = true; } });
  }
  opens.forEach(function (b) {
    b.addEventListener('click', function () {
      var on = b.getAttribute('aria-expanded') !== 'true';
      shut(b); b.setAttribute('aria-expanded', on); d.getElementById(b.getAttribute('aria-controls')).hidden = !on;
    });
  });
  d.addEventListener('click', function (e) { if (!e.target.closest('.nav')) shut(); });
  d.addEventListener('focusin', function (e) { if (!e.target.closest('.nav')) shut(); });
  d.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var b = opens.filter(function (x) { return x.getAttribute('aria-expanded') === 'true'; })[0];
    if (b) { shut(); b.focus(); }
    var m = d.querySelector('.mobile[open]'); if (m) { m.open = false; m.querySelector('summary').focus(); }
  });

  /* reviews */
  $('[data-tabs]').forEach(function (box) {
    var bs = $('.names button', box);
    bs.forEach(function (b) {
      b.addEventListener('click', function () {
        bs.forEach(function (x) { x.setAttribute('aria-pressed', x === b); d.getElementById(x.getAttribute('aria-controls')).classList.toggle('on', x === b); });
      });
    });
  });
  $('[data-step]').forEach(function (s) {
    s.addEventListener('click', function () {
      var bs = $('.names button', s.closest('[data-tabs]')), i = bs.findIndex(function (b) { return b.getAttribute('aria-pressed') === 'true'; });
      var b = bs[(i + +s.dataset.step + bs.length) % bs.length]; b.click();
      b.parentNode.scrollTo({ left: b.offsetLeft - b.parentNode.offsetLeft - 20, behavior: 'smooth' });
    });
  });
  function more(el, cls) {
    el.classList.add(cls);
    var b = d.createElement('button'); b.type = 'button'; b.className = 'readmore'; b.textContent = 'קרא עוד';
    b.addEventListener('click', function () { el.classList.remove(cls); el.tabIndex = -1; el.focus({ preventScroll: true }); b.remove(); });
    el.after(b);
  }
  $('[data-clamp]').forEach(function (el) { more(el, 'clamp'); });
  $('[data-clamp-box]').forEach(function (el) { if (el.dataset.clampBox === 'phone' && !small.matches) return; if (el.scrollHeight > 480) more(el, 'lock'); });
  if (small.matches) $('[data-clamp-phone]').forEach(function (el) { if (el.textContent.length > 150) more(el, 'clamp3'); });

  /* filter is folded on phones */
  if (small.matches) $('[data-mobile-closed]').forEach(function (x) { x.open = false; });

  /* videos and pictures: nothing from YouTube loads before a click */
  function frame(id, title) {
    var f = d.createElement('iframe');
    f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0'; f.title = title || 'YouTube';
    f.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen'; f.allowFullscreen = true;
    f.referrerPolicy = 'strict-origin-when-cross-origin';
    return f;
  }
  function pop(node) {
    var g = d.createElement('dialog'), b = d.createElement('button');
    g.className = 'pop'; b.type = 'button'; b.textContent = 'סגירה'; b.onclick = function () { g.close(); };
    g.append(b, node); g.addEventListener('close', function () { g.remove(); });
    g.addEventListener('click', function (e) { if (e.target === g) g.close(); });
    d.body.append(g); g.showModal();
  }
  function gallery(p) {
    var all = $('a[data-pic]'), n = all.indexOf(p), box = d.createElement('div'), i = new Image(), t = d.createElement('p');
    function show(k) { n = (k + all.length) % all.length; i.src = all[n].href; i.alt = all[n].querySelector('img').alt; t.textContent = (n + 1) + ' מתוך ' + all.length; }
    function btn(txt, by) { var b = d.createElement('button'); b.type = 'button'; b.textContent = txt; b.onclick = function () { show(n + by); }; return b; }
    var row = d.createElement('div'); row.className = 'pop-row'; row.append(btn('הקודמת', -1), t, btn('הבאה', 1));
    box.append(i, row); show(n); pop(box);
    box.closest('dialog').addEventListener('keydown', function (e) { if (e.key === 'ArrowLeft') show(n + 1); if (e.key === 'ArrowRight') show(n - 1); });
  }
  d.addEventListener('click', function (e) {
    if (e.ctrlKey || e.metaKey || e.shiftKey) return;
    var a = e.target.closest('a[data-yt]'), p = e.target.closest('a[data-pic]');
    if (a) {
      e.preventDefault();
      var f = frame(a.dataset.yt, a.getAttribute('aria-label') || a.textContent.trim());
      if (a.hasAttribute('data-pop')) return pop(f);
      var w = d.createElement('div'); w.className = a.className; w.append(f); a.replaceWith(w); f.focus();
    } else if (p) {
      e.preventDefault();
      gallery(p);
    }
  });

  /* hero: the video joins after the page is ready, on large screens only */
  var hero = d.querySelector('.hero'), push = d.querySelector('.push'), v;
  if (hero) {
    var c = navigator.connection || {};
    if (push.dataset.video && !small.matches && !still.matches && !c.saveData) {
      addEventListener('load', function () {
        setTimeout(function () {
          v = d.createElement('video'); v.muted = v.loop = v.playsInline = true; v.preload = 'auto'; v.src = push.dataset.video;
          v.addEventListener('playing', function () { v.classList.add('on'); push.style.animation = 'none'; }, { once: true });
          push.append(v); if (!hero.classList.contains('stopped')) v.play().catch(function () {});
        }, 800);
      });
    }
    var b = d.querySelector('.pp');
    b.addEventListener('click', function () {
      var s = hero.classList.toggle('stopped'); b.setAttribute('aria-label', s ? b.dataset.play : b.dataset.pause);
      if (v) { if (s) v.pause(); else v.play(); }
    });
  }

  var js = $('.jump a');
  if (js.length && window.IntersectionObserver) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (x) { if (x.isIntersecting) js.forEach(function (a) { a.classList.toggle('on', a.hash === '#' + x.target.id); }); });
    }, { rootMargin: '-30% 0px -60%' });
    js.forEach(function (a) { var t = d.querySelector(a.hash); if (t) io.observe(t); });
  }

  /* lead form */
  $('.lead-form').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!window.fetch) return;
      e.preventDefault();
      var btn = f.querySelector('button'), msg = f.querySelector('.lead-msg'), url = d.documentElement.dataset.lead;
      btn.disabled = true; msg.textContent = '';
      fetch(url, { method: 'POST', body: new URLSearchParams(new FormData(f)) })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, t: j.message }; }); })
        .then(function (r) { msg.textContent = r.t; if (r.ok) { f.reset(); d.dispatchEvent(new CustomEvent('gf:lead')); (window.dataLayer = window.dataLayer || []).push({ event: 'gf_lead' }); } })
        .catch(function () { msg.textContent = 'הפרטים לא נשלחו. בדקו את החיבור לאינטרנט ונסו שוב, או התקשרו אלינו.'; })
        .then(function () { btn.disabled = false; });
    });
  });
})();
