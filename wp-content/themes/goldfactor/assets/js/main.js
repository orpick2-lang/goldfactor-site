(function () {
  var self = document.currentScript;
  var d = document, $ = function (s, r) { return [].slice.call((r || d).querySelectorAll(s)); };
  var small = matchMedia('(max-width: 980px)'), still = matchMedia('(prefers-reduced-motion: reduce)');

  /* mega menu: opens on point or click, keeps still while the pointer heads down to the panel, full keyboard use */
  var opens = $('.nav .nav-a[aria-controls]'), siteTop = d.querySelector('.site-top'), nav = d.querySelector('.nav-l'), tops = $('.nav-l>li>.nav-a'), glide;
  var panelOf = function (b) { return d.getElementById(b.getAttribute('aria-controls')); };
  var openOne = function () { return opens.filter(function (b) { return b.getAttribute('aria-expanded') === 'true'; })[0]; };
  function ride(el) { // one gold line that travels between the items
    if (!glide) return;
    el = el || openOne() || nav.querySelector('.here,[aria-current]');
    if (!el) { glide.style.opacity = 0; return; }
    var r = el.getBoundingClientRect(), n = glide.parentNode.getBoundingClientRect();
    glide.style.cssText = 'opacity:1;width:' + r.width + 'px;translate:' + (r.right - n.right) + 'px ' + (r.bottom - n.top - 6) + 'px';
  }
  function shut(except) {
    opens.forEach(function (b) { if (b !== except) { b.setAttribute('aria-expanded', 'false'); panelOf(b).hidden = true; } });
    if (!except) { siteTop.classList.remove('open', 'swap'); ride(); }
  }
  function show(b) {
    var was = openOne(); if (was === b) return;
    siteTop.classList.toggle('swap', !!was); shut(b); b.setAttribute('aria-expanded', 'true'); panelOf(b).hidden = false; siteTop.classList.add('open'); ride(b);
  }
  if (nav) {
    glide = d.createElement('i'); glide.className = 'glide'; siteTop.querySelector('.bar-in').append(glide); ride();
    siteTop.addEventListener('transitionend', function (e) { if (/margin|padding|grid-template|width/.test(e.propertyName) && e.target !== glide) ride(); });
    addEventListener('resize', function () { ride(); }); if (d.fonts) d.fonts.ready.then(function () { ride(); });
    var t, kind = '', at = 0, down = 0, lastY = 0;
    d.addEventListener('pointermove', function (e) { down = e.clientY - lastY; lastY = e.clientY; }, { passive: true });
    [].forEach.call(nav.children, function (li) {
      var a = li.querySelector('.nav-a'); if (!a) return; var has = a.hasAttribute('aria-controls');
      a.addEventListener('pointerenter', function (e) {
        if (e.pointerType !== 'mouse') return; clearTimeout(t); ride(a);
        t = setTimeout(function () { if (a.matches(':hover')) { if (has) { show(a); at = Date.now(); } else shut(); } }, openOne() ? (down > 1 ? 280 : 70) : 120);
      });
      li.addEventListener('pointerleave', function (e) { if (e.pointerType !== 'mouse') return; clearTimeout(t); t = setTimeout(function () { if (!nav.querySelector('.mega:hover,.nav-a:hover')) shut(); }, 280); });
      if (has) panelOf(a).addEventListener('pointerenter', function () { clearTimeout(t); ride(a); });
      if (has) a.addEventListener('pointerdown', function (e) { kind = e.pointerType; });
      if (has) a.addEventListener('click', function (e) { if (a.href) { if (e.detail && kind !== 'mouse' && openOne() !== a) { e.preventDefault(); show(a); } return; } /* a finger opens the panel first; the second tap goes to the page */ if (openOne() !== a) show(a); else if (Date.now() - at > 350) shut(); });
    });
    nav.addEventListener('keydown', function (e) {
      var i = tops.indexOf(d.activeElement), p = d.activeElement.closest('.mega');
      if (i >= 0 && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) { e.preventDefault(); tops[(i + (e.key === 'ArrowLeft' ? 1 : tops.length - 1)) % tops.length].focus(); }
      if (i >= 0 && e.key === 'ArrowDown' && opens.indexOf(tops[i]) >= 0) { e.preventDefault(); show(tops[i]); panelOf(tops[i]).querySelector('a').focus(); }
      if (p && /^Arrow(Up|Down)$/.test(e.key)) { e.preventDefault(); var l = $('a', p), k = l.indexOf(d.activeElement) + (e.key === 'ArrowDown' ? 1 : -1); if (k < 0) openOne().focus(); else if (l[k]) l[k].focus(); }
    });
  }
  d.addEventListener('click', function (e) { if (!e.target.closest('.nav')) shut(); });
  d.addEventListener('focusin', function (e) { if (!e.target.closest('.nav')) shut(); });
  d.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var b = openOne(); if (b) { shut(); b.focus(); }
    var m = d.querySelector('.mobile[open]'); if (m) { var s = m.querySelector('details[open]'); if (s) { s.open = false; s.querySelector('summary').focus(); } else { m.open = false; m.querySelector('summary').focus(); } }
  });
  $('.m-back').forEach(function (b) { b.onclick = function () { var x = b.closest('details'); x.classList.add('bye'); setTimeout(function () { x.open = false; x.classList.remove('bye'); x.querySelector('summary').focus({ preventScroll: true }); }, still.matches ? 0 : 260); }; });

  /* search as you type */
  (function () {
    var w = d.getElementById('find'); if (!w || !w.showModal) return;
    var inp = w.querySelector('input'), list = w.querySelector('ul'), start = w.querySelector('.f-start'), none = w.querySelector('.f-none'), say = d.getElementById('f-say'), rows, asked, at = -1;
    var KIND = { home: 'בית אבות', area: 'אזור וסוג טיפול', guide: 'מדריך', page: 'עמוד' }, ORDER = { area: 0, home: 1, page: 2, guide: 3 };
    var plain = function (s) { return s.toLowerCase().replace(/[\u0591-\u05C7"'׳״’“”]/g, '').replace(/[-–|/,.()?!:]/g, ' ').replace(/\s+/g, ' ').trim(); };
    function load() { if (asked) return; asked = 1; fetch(w.dataset.src).then(function (r) { return r.json(); }).then(function (j) { rows = j.map(function (x) { return { t: x[0], u: x[1], k: x[2], c: x[3], p: ' ' + plain(x[0]), q: ' ' + plain(x[0] + ' ' + x[3]) }; }); run(); }).catch(function () { asked = 0; }); }
    function open() { load(); var m = d.querySelector('.mobile[open]'); if (m) m.open = false; shut(); w.showModal(); inp.select(); }
    function esc(s) { var e = d.createElement('i'); e.textContent = s; return e.innerHTML; }
    function lit(t, words) { var h = esc(t); words.forEach(function (x) { if (x.length > 1) h = h.replace(new RegExp('(' + x.replace(/[^\u05d0-\u05eaa-z0-9]/gi, '') + ')(?![^<]*>)', 'i'), '<mark>$1</mark>'); }); return h; }
    function run() {
      var q = plain(inp.value), words = q.split(' ').filter(Boolean); at = -1; list.textContent = ''; inp.removeAttribute('aria-activedescendant');
      start.hidden = !!q; none.hidden = true; list.hidden = true; inp.setAttribute('aria-expanded', 'false');
      if (!q || !rows) return;
      var hit = rows.map(function (r) {
        var s = 0, ok = words.every(function (x) { var i = r.q.indexOf(' ' + x), j = r.q.search(new RegExp(' [בהלומש]' + x.replace(/[^\u05d0-\u05eaa-z0-9]/gi, '.'))); if (i >= 0) s += 6; else if (j >= 0) s += 5; else if (r.q.indexOf(x) >= 0) s += 1; else return false; return true; });
        return ok ? { r: r, s: s + (r.p.indexOf(' ' + q) === 0 ? 8 : 0) - ORDER[r.k] - r.t.length / 90 } : null;
      }).filter(Boolean).sort(function (a, b) { return b.s - a.s; }).slice(0, 9);
      none.hidden = !!hit.length; list.hidden = !hit.length; inp.setAttribute('aria-expanded', !!hit.length); say.textContent = hit.length + ' תוצאות';
      hit.forEach(function (h, i) { var li = d.createElement('li'); li.id = 'f-' + i; li.setAttribute('role', 'option'); li.innerHTML = '<a tabindex="-1" href="' + esc(h.r.u).replace(/"/g, '&quot;') + '"><b>' + lit(h.r.t, words) + '</b><span>' + esc(h.r.c || KIND[h.r.k]) + '</span></a>'; list.append(li); });
      pick(0);
    }
    function pick(i) { var l = list.children; if (!l.length) return; if (l[at]) l[at].removeAttribute('aria-selected'); at = (i + l.length) % l.length; l[at].setAttribute('aria-selected', 'true'); inp.setAttribute('aria-activedescendant', l[at].id); l[at].scrollIntoView({ block: 'nearest' }); }
    $('[data-find]').forEach(function (b) { b.addEventListener('click', open); b.addEventListener('pointerenter', load, { once: true }); });
    inp.addEventListener('input', run);
    inp.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown') { e.preventDefault(); pick(at + 1); } if (e.key === 'ArrowUp') { e.preventDefault(); pick(at - 1); }
      if (e.key === 'Enter') { e.preventDefault(); var a = list.children[at]; if (a) a.firstChild.click(); }
    });
    w.querySelector('.f-x').onclick = function () { w.close(); };
    w.addEventListener('click', function (e) { if (e.target === w) w.close(); });
    d.addEventListener('keydown', function (e) { if (w.open || /INPUT|TEXTAREA|SELECT/.test(d.activeElement.tagName)) return; if (e.key === '/' || ((e.ctrlKey || e.metaKey) && e.code === 'KeyK')) { e.preventDefault(); open(); } });
  })();

  /* reviews */
  $('[data-tabs]').forEach(function (box) {
    var bs = $('.names button', box);
    bs.forEach(function (b) {
      b.addEventListener('click', function () {
        function swap() { bs.forEach(function (x) { x.setAttribute('aria-pressed', x === b); d.getElementById(x.getAttribute('aria-controls')).classList.toggle('on', x === b); }); }
        if (d.startViewTransition && !still.matches) d.startViewTransition(swap); else swap();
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
    if (cls === 'clamp' && el.scrollHeight <= el.clientHeight + 2) return el.classList.remove(cls);
    var b = d.createElement('button'); b.type = 'button'; b.className = 'readmore'; b.textContent = 'קרא עוד';
    var card = el.closest('.rail figure');
    if (card) { b.addEventListener('click', function () { var c = card.cloneNode(true); c.querySelector('.clamp').classList.remove('clamp'); c.querySelector('.readmore').remove(); c.className = 'full-rev'; morph(card, function () { pop(c); return c; }); }); el.after(b); return; }
    b.addEventListener('click', function () { el.classList.remove(cls); el.tabIndex = -1; el.focus({ preventScroll: true }); b.remove(); });
    el.after(b);
  }
  document.fonts.ready.then(function () { $('[data-clamp]').forEach(function (el) { more(el, 'clamp'); }); });
  $('[data-clamp-box]').forEach(function (el) { if (el.dataset.clampBox === 'phone' && !small.matches) return; if (el.scrollHeight > 480) more(el, 'lock'); });
  if (small.matches) $('[data-clamp-phone]').forEach(function (el) { if (el.textContent.length > 150) more(el, 'clamp3'); });

  /* pictures inside pages open large */
  $('.gx-gal img, .gx-quotes img, .pr-c > img, .prose .wp-block-image:not(.gx-ico,.gx-emb) img').forEach(function (i) {
    if (i.closest('a')) return;
    var a = d.createElement('a'), set = (i.getAttribute('srcset') || '').split(/,\s+/).map(function (x) { return x.trim().split(' '); }).sort(function (x, y) { return parseInt(y[1]) - parseInt(x[1]); });
    a.href = set[0] && set[0][0] ? set[0][0] : i.src; a.dataset.pic = ''; a.setAttribute('aria-label', i.alt || 'תמונה, הגדלה'); i.replaceWith(a); a.append(i);
  });
  /* a wall of reviews: long ones are folded, twelve at a time */
  $('.gx-quotes').forEach(function (w) {
    var all = Array.from(w.children), n = 12, b = d.createElement('button');
    if (all.length < 7) return;
    all.forEach(function (q) {
      if (q.textContent.length < 520) return;
      var x = d.createElement('button'); x.type = 'button'; x.className = 'readmore'; x.textContent = 'לקריאת הביקורת המלאה';
      q.classList.add('fold'); x.onclick = function () { q.classList.remove('fold'); x.remove(); }; q.append(x);
    });
    if (all.length <= n) return;
    function show() { all.forEach(function (q, k) { q.hidden = k >= n; }); if (n >= all.length) b.remove(); }
    b.type = 'button'; b.className = 'btn btn-line wall-more'; b.textContent = 'להצגת ביקורות נוספות'; b.onclick = function () { n += 12; show(); };
    w.after(b); show();
  });

  /* recommendations: one voice at a time, and a wall of all the others */
  (function () {
    var list = d.getElementById('pr-list'), cards = $('.pr-c'); if (!cards.length) return;
    if (list) {
      var f = Array.from(list.children), dots = $('.pr-nav .dot'), at = 0, x0, timer, box = list.closest('.pr-big');
      var go = function (i) { at = (i + f.length) % f.length; f.forEach(function (x, k) { x.classList.toggle('on', k === at); }); dots.forEach(function (x, k) { x.classList.toggle('on', k === at); }); };
      var rest = function () { clearInterval(timer); timer = 0; };
      $('.pr-nav button').forEach(function (b) { b.addEventListener('click', function () { rest(); go(b.dataset.go ? at + +b.dataset.go : +b.dataset.at); }); });
      list.addEventListener('pointerdown', function (e) { x0 = e.clientX; });
      list.addEventListener('pointerup', function (e) { var m = e.clientX - x0; if (Math.abs(m) > 50) { rest(); go(at + (m > 0 ? 1 : -1)); } });
      list.style.touchAction = 'pan-y';
      ['pointerenter', 'focusin'].forEach(function (n) { box.addEventListener(n, rest); });
      if (!still.matches) new IntersectionObserver(function (e) { rest(); if (e[0].isIntersecting && !box.matches(':hover')) timer = setInterval(function () { go(at + 1); }, 7000); }, { threshold: .5 }).observe(list);
    }
    var n = 12, more = d.querySelector('.pr-more');
    function show() {
      cards.forEach(function (c, i) { c.hidden = i >= n; }); more.hidden = cards.length <= n;
    }
    more.addEventListener('click', function () { n += 12; show(); });
    cards.forEach(function (c) {
      if (!c.classList.contains('long')) return;
      var b = d.createElement('button'); b.type = 'button'; b.className = 'readmore'; b.textContent = 'לקריאת הביקורת המלאה';
      b.onclick = function () { c.classList.add('full'); b.remove(); }; c.querySelector('blockquote').after(b);
    });
    show();
  })();

  /* a row that slides: arrows, marks */
  document.querySelectorAll('[data-slide]').forEach(function (b) {
    var r = b.querySelector('ul,.gx-slide'), go = b.querySelectorAll('.s-go'), d = b.querySelector('.s-dots'), n = 0;
    var step = function () { return r.children.length > 1 ? Math.abs(r.children[1].offsetLeft - r.children[0].offsetLeft) : r.clientWidth; };
    var mark = function () {
      var max = r.scrollWidth - r.clientWidth, x = Math.abs(r.scrollLeft), c = Math.round(max / step()) + 1;
      if (c !== n) { n = c; d.innerHTML = c > 1 ? new Array(c + 1).join('<i></i>') : ''; }
      var at = Math.min(n - 1, x >= max - 4 ? n - 1 : Math.round(x / step()));
      [].forEach.call(d.children, function (i, k) { i.className = k === at ? 'on' : ''; });
      go[0].disabled = x < 4; go[1].disabled = x >= max - 4;
    };
    [].forEach.call(go, function (g) { g.onclick = function () { r.scrollBy({ left: -g.dataset.go * step(), behavior: 'smooth' }); }; });
    r.addEventListener('scroll', mark, { passive: true }); addEventListener('resize', mark); mark();
  });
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
  /* the thing you clicked grows into the dialog */
  function morph(from, open) {
    if (!d.startViewTransition || still.matches) return open();
    var to; from.style.viewTransitionName = 'grow';
    var vt = d.startViewTransition(function () { from.style.viewTransitionName = ''; to = open(); to.style.viewTransitionName = 'grow'; });
    vt.ready.catch(function () {});
    vt.finished.catch(function () {}).then(function () { to.style.viewTransitionName = ''; });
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
      if (a.hasAttribute('data-pop')) return morph(a, function () { pop(f); return f; });
      var w = d.createElement('div'); w.className = a.className; w.append(f); a.replaceWith(w); f.focus();
    } else if (p) {
      e.preventDefault();
      gallery(p);
    }
  });

  /* contact window: opens from the side button, keeps what was typed, answers in place */
  (function () {
    var t = d.getElementById('talk'), tab = d.querySelector('.side-tab'); if (!t || !t.showModal) return;
    var f = t.querySelector('form'), from, KEY = 'gf-talk', y0 = null;
    try { var saved = JSON.parse(sessionStorage.getItem(KEY) || '{}'); ['name', 'phone', 'email'].forEach(function (k) { if (saved[k]) f.elements[k].value = saved[k]; }); } catch (e) {}
    f.addEventListener('input', function () { try { sessionStorage.setItem(KEY, JSON.stringify({ name: f.elements.name.value, phone: f.elements.phone.value, email: f.elements.email.value })); } catch (e) {} });
    function open(e) {
      if (e.ctrlKey || e.metaKey || e.shiftKey) return;
      e.preventDefault(); from = e.currentTarget; t.classList.remove('done', 'bye'); t.style.translate = '';
      t.showModal(); d.documentElement.classList.add('talking');
      var first = ['name', 'phone'].map(function (k) { return f.elements[k]; }).filter(function (x) { return !x.value; })[0];
      if (first && !small.matches) first.focus({ preventScroll: true }); else t.querySelector('.talk-x').focus({ preventScroll: true });
    }
    function shut() {
      if (!t.open || t.classList.contains('bye')) return;
      var end = function () { t.classList.remove('bye'); t.close(); };
      if (still.matches) return end();
      t.classList.add('bye'); setTimeout(end, 320);
    }
    $('[data-talk]').forEach(function (b) { b.addEventListener('click', open); });
    t.querySelector('.talk-x').addEventListener('click', shut);
    t.addEventListener('cancel', function (e) { e.preventDefault(); shut(); });
    t.addEventListener('click', function (e) { if (e.target === t) shut(); });
    t.addEventListener('close', function () { d.documentElement.classList.remove('talking'); if (from) from.focus({ preventScroll: true }); });
    f.addEventListener('sent', function () { t.classList.add('done'); try { sessionStorage.removeItem(KEY); } catch (e) {} });
    /* on a phone the sheet can be pulled down */
    t.addEventListener('touchstart', function (e) { y0 = small.matches && t.scrollTop < 1 && !e.target.closest('input') ? e.touches[0].clientY : null; }, { passive: true });
    t.addEventListener('touchmove', function (e) { if (y0 === null) return; var m = Math.max(0, e.touches[0].clientY - y0); t.style.transition = 'none'; t.style.translate = '0 ' + m + 'px'; }, { passive: true });
    t.addEventListener('touchend', function (e) { if (y0 === null) return; var m = e.changedTouches[0].clientY - y0; t.style.transition = ''; if (m > 110) shut(); else t.style.translate = ''; y0 = null; });
    /* the button steps aside while a form is already on the screen */
    if (tab && window.IntersectionObserver) {
      var seen = new Set(), ob = new IntersectionObserver(function (es) { es.forEach(function (x) { seen[x.isIntersecting ? 'add' : 'delete'](x.target); }); tab.classList.toggle('away', seen.size > 0); }, { rootMargin: '-25% 0px' });
      $('section.lead').forEach(function (x) { ob.observe(x); });
    }
  })();

  /* header: condenses once the page moves */
  var top = d.querySelector('.site-top'), mark = d.createElement('i');
  mark.style.cssText = 'position:absolute;top:0;height:90px;width:1px;pointer-events:none'; d.body.prepend(mark);
  new IntersectionObserver(function (e) { top.classList.toggle('scrolled', !e[0].isIntersecting); }).observe(mark);

  /* services rail */
  $('[data-rail]').forEach(function (b) {
    b.addEventListener('click', function () { var r = d.getElementById(b.getAttribute('aria-controls')), c = r.firstElementChild; r.scrollBy({ left: -b.dataset.rail * (c.offsetWidth + 24) * 2, behavior: still.matches ? 'auto' : 'smooth' }); });
  });

  /* where each card stands in its rail */
  $('.rail').forEach(function (r) {
    var due = 0;
    function place() {
      due = 0; var w = r.clientWidth;
      [].map.call(r.children, function (c) { return [c, c.offsetLeft - r.scrollLeft - (r.offsetParent === c.offsetParent ? r.offsetLeft : 0), c.offsetWidth]; }).forEach(function (q) {
        var l = Math.max(0, -q[1]) / q[2], t = Math.max(0, q[1] + q[2] - w) / q[2], e = Math.min(1, Math.max(l, t));
        q[0].style.setProperty('--e', e.toFixed(3)); q[0].style.setProperty('--s', l > t ? -1 : 1);
        q[0].style.setProperty('--p', Math.max(-1, Math.min(1, (q[1] + q[2] / 2) / w * 2 - 1)).toFixed(3));
      });
    }
    r.addEventListener('scroll', function () { if (!due) due = requestAnimationFrame(place); }, { passive: true });
    new ResizeObserver(place).observe(r);
  });

  /* rails can be dragged with the mouse */
  $('.rail').forEach(function (r) {
    var x = null, moved = 0, from = 0;
    r.addEventListener('pointerdown', function (e) { if (e.pointerType === 'mouse' && !e.button) { x = e.clientX; from = r.scrollLeft; moved = 0; } });
    addEventListener('pointermove', function (e) { if (x === null) return; moved = e.clientX - x; if (Math.abs(moved) > 5) { r.classList.add('drag'); r.scrollLeft = from - moved; } });
    addEventListener('pointerup', function () { if (x === null) return; x = null; r.classList.remove('drag'); });
    r.addEventListener('dragstart', function (e) { e.preventDefault(); });
    r.addEventListener('click', function (e) { if (Math.abs(moved) > 5) { e.preventDefault(); e.stopPropagation(); moved = 0; } }, true);
  });

  if (matchMedia('(hover: hover) and (pointer: fine)').matches && !still.matches) {
    /* eased wheel scrolling (native scroll underneath, so links, keyboard and find-in-page work as usual) */
    var s = d.createElement('script'); s.src = self.src.replace('main.js', 'lenis.min.js');
    s.onload = function () { window.gfLenis = new window.Lenis({ autoRaf: true, lerp: .11, anchors: { offset: -96 }, prevent: function (n) { return n.closest && n.closest('dialog,.mega,select'); } }); };
    d.head.append(s);
    /* light follows the pointer; panels lean toward it */
    $('.h-rev figure,.home .lead .wrap').forEach(function (el) {
      el.addEventListener('pointermove', function (e) { var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height; el.style.setProperty('--x', x); el.style.setProperty('--y', y); });
    });
    /* the emblem at the top of the lists turns a little toward the pointer */
    var jewel = d.querySelector('.ihead .seal-e');
    if (jewel) jewel.closest('.ihead').addEventListener('pointermove', function (e) { var r = jewel.getBoundingClientRect(), lim = function (n) { return Math.max(-1, Math.min(1, n)); }; jewel.style.setProperty('--tx', lim((e.clientX - r.left - r.width / 2) / 600)); jewel.style.setProperty('--ty', lim((e.clientY - r.top - r.height / 2) / 300)); });
    /* main buttons pull slightly toward the pointer */
    $('.btn').forEach(function (el) {
      el.addEventListener('pointermove', function (e) { var r = el.getBoundingClientRect(); el.style.translate = ((e.clientX - r.left - r.width / 2) * .12).toFixed(1) + 'px ' + ((e.clientY - r.top - r.height / 2) * .22).toFixed(1) + 'px'; });
      el.addEventListener('pointerleave', function () { el.style.translate = ''; });
    });
    /* a drag cursor over the rails */
    var cur = d.createElement('i'); cur.className = 'dragger'; cur.setAttribute('aria-hidden', 'true'); d.body.append(cur);
    $('.rail').forEach(function (r) {
      r.addEventListener('pointermove', function (e) { cur.style.transform = 'translate(' + e.clientX + 'px,' + e.clientY + 'px)'; cur.classList.toggle('on', !e.target.closest('button')); });
      r.addEventListener('pointerleave', function () { cur.classList.remove('on'); });
    });
  }

  /* hero film: joins after the page is ready, plays one clean segment in a loop */
  var hero = d.querySelector('.hero'), film = d.querySelector('.film'), pp = d.querySelector('.film-p'), ctl = null;
  function fileFilm(src) {
    var v = d.createElement('video'); v.muted = v.loop = v.playsInline = true; v.src = src;
    v.addEventListener('playing', function () { film.classList.add('on'); }, { once: true });
    film.append(v); v.play().catch(function () {});
    return { play: function () { v.play(); }, pause: function () { v.pause(); } };
  }
  function tubeFilm(id, from, to) {
    var f = d.createElement('iframe'), quick = innerWidth > 980 && !hero, warm = Math.max(0, quick ? from : from - 4), alive = 0, state = -1, sharp = 0, began = 0;
    f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&mute=1&controls=0&playsinline=1&disablekb=1&fs=0&rel=0&iv_load_policy=3&cc_load_policy=0&enablejsapi=1&start=' + warm + '&origin=' + encodeURIComponent(location.origin);
    f.allow = 'autoplay; encrypted-media'; f.tabIndex = -1; f.title = ''; f.referrerPolicy = 'strict-origin-when-cross-origin';
    function say(m) { if (f.contentWindow) f.contentWindow.postMessage(JSON.stringify(m), '*'); }
    function cmd(n, a) { say({ event: 'command', func: n, args: a || [] }); }
    addEventListener('message', function (e) {
      if (e.source !== f.contentWindow || typeof e.data !== 'string') return;
      var m; try { m = JSON.parse(e.data); } catch (x) { return; }
      var n = m.info || {}, t = n.currentTime;
      if (n.playbackQuality) sharp = /^hd|high/.test(n.playbackQuality) || (innerWidth < 700 && n.playbackQuality === 'large');
      if (typeof n.playerState === 'number') { state = n.playerState; if (state !== 1) film.classList.remove('on'); if (state === 2) began = 0; }
      if (typeof t !== 'number') return;
      alive = 1; if (state === 1 && !began) began = Date.now();
      /* stays on the sharp still until YouTube delivers HD, so nobody sees a blurred film */
      if (!began || Date.now() - began < (quick ? 150 : 3600) || !sharp) { if (to && t > to) cmd('seekTo', [from, true]); return; }
      if (to && t > to - 1.3) film.classList.remove('on');
      if (to && t > to) cmd('seekTo', [Math.max(0, from - .4), true]);
      else if (state === 1 && t >= from && (!to || t < to - 1.3)) { film.classList.add('on'); if (pp) pp.hidden = false; }
    });
    var hi = setInterval(function () { if (alive) return clearInterval(hi); say({ event: 'listening', id: 1, channel: 'widget' }); }, 120);
    setTimeout(function () { clearInterval(hi); }, 15000);
    film.append(f);
    return { play: function () { cmd('playVideo'); }, pause: function () { cmd('pauseVideo'); } };
  }
  if (pp) pp.addEventListener('click', function () { var s = pp.classList.toggle('off'); ctl[s ? 'pause' : 'play'](); pp.setAttribute('aria-label', s ? 'הפעלת הסרטון' : 'השהיית הסרטון'); });
  if (film) {
    var net = navigator.connection || {};
    if (!still.matches && !net.saveData) (film.dataset.film && !hero ? function (n, f) { f(); } : addEventListener)('load', function () {
      setTimeout(function () {
        if (window.gfScene) ctl = window.gfScene;
        else if (film.dataset.video) ctl = fileFilm(film.dataset.video);
        else if (film.dataset.film) ctl = tubeFilm(film.dataset.film, +film.dataset.from, +film.dataset.to);
        /* rests while it is off screen: smoother scrolling, less battery */
        if (ctl && film.dataset.film && !hero) new IntersectionObserver(function (e) { if (pp && pp.classList.contains('off')) return; ctl[e[0].isIntersecting ? 'play' : 'pause'](); }).observe(film);
      }, film.dataset.film && !hero ? 0 : 600);
    });
  }
  if (hero) {
    /* the two portraits: they change by themselves until the visitor picks one */
    var sl = [].slice.call(hero.querySelectorAll('.sl')), now = 0;
    function turnTo(i) {
      now = i; film.classList.toggle('two', !!i);
      sl.forEach(function (x, k) { x.classList.toggle('on', k === i); x.setAttribute('aria-pressed', k === i); });
      if (window.gfScene && window.gfScene.show) window.gfScene.show(i);
    }
    sl.forEach(function (x, i) { x.addEventListener('click', function () { turnTo(i); hero.classList.add('stopped'); if (ctl) ctl.pause(); }); x.addEventListener('animationend', function () { if (scrollY < hero.offsetHeight) turnTo((now + 1) % sl.length); else { x.classList.remove('on'); void x.offsetWidth; x.classList.add('on'); } }); });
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
        .then(function (r) { msg.textContent = r.t; if (r.ok) { f.reset(); f.dispatchEvent(new CustomEvent('sent', { bubbles: true })); d.dispatchEvent(new CustomEvent('gf:lead')); (window.dataLayer = window.dataLayer || []).push({ event: 'gf_lead' }); } })
        .catch(function () { msg.textContent = 'הפרטים לא נשלחו. בדקו את החיבור לאינטרנט ונסו שוב, או התקשרו אלינו.'; })
        .then(function () { btn.disabled = false; });
    });
  });

  /* The podcast: the episode that is pointed at goes up on the screen. */
  var eps = d.querySelector('.h-pod .eps');
  if (eps) ['pointerover', 'focusin'].forEach(function (t) {
    eps.addEventListener(t, function (e) {
      var a = e.target.closest('a[data-ep]'); if (!a || !d.querySelector('.scr [data-ep="' + a.dataset.ep + '"]')) return;
      d.querySelectorAll('.h-pod [data-ep]').forEach(function (x) { x.classList.toggle('on', x.dataset.ep === a.dataset.ep); });
    });
  });

  /* A home's card: more photos, fetched only when someone reaches for them. */
  var AR = function (x) { return '<svg width="14" height="22" viewBox="0 0 14 22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' + x + '"/></svg>'; };
  function homeCard(p) {
    var r = p.firstElementChild, n = p.dataset.pics.split(' '), dots = d.createElement('div'), at = 0, ready = false, link = p.parentNode.querySelector('a');
    dots.className = 'hm-d'; dots.innerHTML = '<i class="on"></i>' + n.map(function () { return '<i></i>'; }).join(''); p.append(dots); p.classList.add('many');
    var b = [['pv', 'התמונה הקודמת', 'M3 3l8 8-8 8'], ['nx', 'התמונה הבאה', 'M11 3l-8 8 8 8']].map(function (x, k) {
      var e = d.createElement('button'); e.type = 'button'; e.className = 'hm-n ' + x[0]; e.setAttribute('aria-label', x[1]); e.innerHTML = AR(x[2]); e.disabled = !k;
      e.addEventListener('click', function () { fill(); r.scrollTo({ left: -(at + (k ? 1 : -1)) * r.clientWidth, behavior: still.matches ? 'auto' : 'smooth' }); }); p.append(e); return e;
    });
    function fill() { if (ready) return; ready = true; n.forEach(function (u) { var i = new Image(); i.alt = ''; i.decoding = 'async'; i.src = u; r.append(i); }); }
    p.addEventListener('pointerenter', fill); p.addEventListener('touchstart', fill, { passive: true }); b[1].addEventListener('focus', fill);
    r.addEventListener('click', function () { link.click(); });
    r.addEventListener('scroll', function () { var i = Math.round(-r.scrollLeft / r.clientWidth); if (i === at || i < 0) return; at = i; b[0].disabled = !i; b[1].disabled = i === n.length; [].forEach.call(dots.children, function (x, k) { x.classList.toggle('on', k === i); }); }, { passive: true });
  }
  $('.hm-p[data-pics]').forEach(homeCard);

  /* The lists of homes: a choice changes the list at once, the address and the title follow. */
  (function () {
    var fl = d.querySelector('.fl'), main = d.querySelector('.homes .list-m'); if (!fl || !main || !window.URLSearchParams) return;
    var box = fl.querySelector('details'), ins = [].slice.call(fl.querySelectorAll('input')), all = null, asked = null, shown = 0, STEP = 12, now = [];
    var cards = main.querySelector('.cards') || main.appendChild(el('div', 'cards')), bar = main.querySelector('.found') || main.insertBefore(el('div', 'found', '<p class="count" role="status"></p>'), main.firstChild);
    var count = bar.querySelector('.count'), nav = main.querySelector('.pagination'), none = main.querySelector('.empty'), base = fl.dataset.base || '', home = location.href, root = new URL(fl.querySelector('.fl-x').href, home);
    var go = fl.querySelector('.fl-b .btn-main'), sum = fl.querySelector('.fl-s'), sum0 = sum.textContent, wipe = fl.querySelector('.fl-x').textContent;
    var h1 = d.querySelector('.ihead h1'), intro = d.querySelector('.ihead .intro'), crumb = d.querySelector('.crumbs [aria-current]'), first = [h1.textContent, crumb ? crumb.textContent : '', d.title], more = $('main .tb,main .sec.mist:has(>.art)');
    function el(t, c, h) { var e = d.createElement(t); e.className = c; if (h) e.innerHTML = h; return e; }
    function label(i) { return i.parentNode.querySelector('span').textContent; }
    function picked() { return ins.filter(function (i) { return i.checked; }); }
    function key() { return base + '|' + picked().map(function (i) { return i.value; }).join(); }
    function words(n) { return n === 1 ? 'בית אבות אחד' : '<b>' + n + '</b> בתי אבות'; }

    var chips = el('div', 'fl-c'); bar.append(chips);
    /* past the panel it goes along with the reader as one slim line: number, kinds of care, areas, reset */
    var inn = fl.querySelector('.fl-in'), areas = fl.querySelector('.fl-area'), num = el('p', 'fl-num'), ab = el('button', 'fl-ab', '<span></span><svg width="12" height="8" viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 1.500l5 5 5-5"/></svg>'), rs = el('button', 'fl-r', wipe), hold = el('div', 'fl-hold'), mini = false;
    num.setAttribute('aria-hidden', 'true'); ab.type = rs.type = 'button'; ab.setAttribute('aria-expanded', 'false'); inn.prepend(num); areas.append(ab); inn.append(rs); fl.before(hold); rs.addEventListener('click', clear);
    function toList() { var y = (mini ? cards : main).getBoundingClientRect().top + scrollY - (small.matches ? 160 : 166); if (window.gfLenis) window.gfLenis.scrollTo(y, { immediate: true, force: true }); scrollTo({ top: y, behavior: 'instant' }); }
    function drop(on) { areas.classList.toggle('open', on); ab.setAttribute('aria-expanded', on); }
    ab.addEventListener('click', function () { drop(!areas.classList.contains('open')); });
    fl.addEventListener('keydown', function (e) { if (e.key === 'Escape' && areas.classList.contains('open')) { drop(false); ab.focus(); } });
    d.addEventListener('pointerdown', function (e) { if (!areas.contains(e.target)) drop(false); });
    function follow() {
      follow.due = 0; var on = false;
      if (!small.matches) { var b = (mini ? hold : fl).getBoundingClientRect().bottom, m = main.getBoundingClientRect(); on = b < 176 && m.bottom > 330; }
      if (on === mini) return;
      if (on) hold.style.height = fl.offsetHeight + parseFloat(getComputedStyle(fl).marginTop) + 'px'; else { hold.style.height = ''; drop(false); }
      mini = on; fl.classList.toggle('mini', on);
    }
    ['scroll', 'resize'].forEach(function (n) { addEventListener(n, function () { if (!follow.due) follow.due = requestAnimationFrame(follow); }, { passive: true }); });

    var foot = el('div', 'fl-m', '<p></p><i><b></b></i><button class="btn btn-line" type="button">עוד בתי אבות</button>'); foot.hidden = true; main.append(foot);
    foot.querySelector('button').addEventListener('click', function () { var at = cards.children.length; load().then(function () { if (!now.length) now = match(); add(); var a = cards.children[at]; if (a) a.querySelector('a').focus({ preventScroll: true }); }).catch(function () { if (nav) { nav.hidden = false; foot.hidden = true; } }); });

    function load() {
      return asked = asked || fetch(fl.dataset.homes).then(function (r) { if (!r.ok) throw 0; return r.text(); }).then(function (t) {
        var p = new DOMParser().parseFromString(t, 'text/html'); all = [].map.call(p.querySelectorAll('[data-t]'), function (x) { return { t: x.dataset.t.split(' '), h: x.innerHTML }; });
        load.page = {}; [].forEach.call(p.querySelectorAll('[data-page]'), function (x) { load.page[x.dataset.page] = [x.dataset.h, x.textContent, x.dataset.n]; });
      }).catch(function (e) { asked = null; throw e; });
    }
    function has(x, c, a) { return (!base || x.t.indexOf(base) > -1) && (!c || x.t.indexOf(c) > -1) && (!a.length || a.some(function (s) { return x.t.indexOf(s) > -1; })); }
    function sel() { var p = picked(); return { c: p.filter(function (i) { return i.type === 'radio'; }).map(function (i) { return i.value; })[0] || '', a: p.filter(function (i) { return i.type !== 'radio'; }).map(function (i) { return i.value; }) }; }
    function match() { var s = sel(); return all.filter(function (x) { return has(x, s.c, s.a); }); }
    function progress(n) { foot.hidden = shown >= n; if (nav) nav.hidden = true; foot.querySelector('p').textContent = shown + ' מתוך ' + n; foot.querySelector('b').style.scale = shown / n + ' 1'; }
    function add() {
      var part = now.slice(shown, now.length - shown <= STEP + 3 ? now.length : shown + STEP), at = cards.children.length;
      cards.insertAdjacentHTML('beforeend', part.map(function (x) { return x.h; }).join('')); shown += part.length;
      [].slice.call(cards.children, at).forEach(function (c, i) { c.style.setProperty('--k', i % STEP); c.classList.add('in'); var p = c.querySelector('.hm-p[data-pics]'); if (p) homeCard(p); }); mark(); progress(now.length);
    }
    function mark() { var on = picked().filter(function (i) { return i.type === 'radio'; }).map(label)[0]; $('.homes .hm-f li').forEach(function (l) { l.classList.toggle('on', l.textContent === on); }); }
    function face() {
      var p = picked(), n = p.map(label); if (base) n.unshift(fl.dataset.baseL);
      chips.textContent = ''; (base ? [null] : []).concat(p).forEach(function (i, k) {
        var b = el('button', 'fl-k'); b.type = 'button'; b.textContent = n[k]; b.setAttribute('aria-label', 'הסרת הבחירה: ' + n[k]); b.append(el('i', ''));
        b.addEventListener('click', function () { if (i) i.checked = false; else base = ''; change(true); }); chips.append(b);
      });
      if (n.length > 1) { var w = el('button', 'fl-w'); w.type = 'button'; w.textContent = wipe; w.addEventListener('click', clear); chips.append(w); }
      sum.textContent = n.length ? n.join(', ') : sum0; var an = p.filter(function (i) { return i.type !== 'radio'; }).map(label); ab.firstChild.textContent = an.length > 1 ? an[0] + ' ועוד ' + (an.length - 1) : an[0] || 'כל האזורים'; ab.classList.toggle('on', !!an.length); rs.hidden = !n.length; fl.classList.toggle('has', !!n.length);
    }
    function clear(e) { if (e) e.preventDefault(); ins.forEach(function (i) { i.checked = false; }); base = ''; change(true); }
    function facets() {
      var s = sel(); ins.forEach(function (i) {
        var r = i.type === 'radio', n = all.filter(function (x) { return r ? has(x, i.value, s.a) : has(x, s.c, [i.value]); }).length;
        i.parentNode.querySelector('.fl-n').textContent = n; i.disabled = !n && !i.checked;
      });
    }
    var start = key(), rate = location.pathname === root.pathname; /* on the general list the words fit every mix */
    function change(up) {
      face(); cards.classList.add('wait');
      load().then(function () {
        now = match(); shown = 0; cards.textContent = ''; cards.classList.remove('wait'); facets(); num.innerHTML = count.innerHTML = words(now.length);
        if (go) go.textContent = now.length === 1 ? 'הצגת בית אבות אחד' : 'הצגת ' + now.length + ' בתי אבות';
        if (none) none.hidden = !!now.length; if (now.length) add(); else foot.hidden = true;
        /* the head of the page speaks about what is shown */
        var p = picked(), same = key() === start, pg = same ? null : load.page[!base && p.length === 1 ? p[0].value : ''];
        if (pg && !base) { h1.textContent = pg[0]; if (crumb) crumb.textContent = pg[2]; d.title = pg[2] + first[2].replace(/^[^|]*(?=\||$)/, ' '); } else if (same) { h1.textContent = first[0]; if (crumb) crumb.textContent = first[1]; d.title = first[2]; }
        var own = same || base || rate && p.length !== 1; if (intro) intro.hidden = !own; more.forEach(function (x) { x.hidden = !own; });
        var u = new URL(root), q = new URLSearchParams(); p.forEach(function (i) { q.append(i.name, i.value); }); u.search = q; history.replaceState(null, '', same || base ? home : u);
        if (mini || up && bar.getBoundingClientRect().top < 0) toList();
      }).catch(function () { fl.submit(); });
    }
    var was = null; /* a second press on the chosen kind of care lets it go */
    ins.forEach(function (i) {
      if (i.type === 'radio') { i.parentNode.addEventListener('pointerdown', function () { was = i.checked ? i : null; }); i.addEventListener('click', function () { if (was === i) { i.checked = false; was = null; change(); } }); }
      i.addEventListener('change', function () { change(); });
    });
    fl.addEventListener('submit', function (e) { e.preventDefault(); e.stopImmediatePropagation(); box.open = false; toList(); });
    go.addEventListener('click', function (e) { e.preventDefault(); box.open = false; toList(); });
    fl.querySelector('.fl-x').addEventListener('click', clear);
    d.addEventListener('click', function (e) { if (small.matches && box.open && !fl.contains(e.target) && e.target.isConnected) box.open = false; });
    fl.classList.add('live'); face(); mark(); num.innerHTML = count.innerHTML; follow();
    if (go) go.textContent = 'הצגת ' + (count.textContent || '');

    /* the numbered pages stay for Google; here more homes join the same page */
    var total = parseInt(count.textContent, 10) || 0; shown = cards.children.length;
    if (nav && !/[/-]page[/-]\d/.test(decodeURI(location.pathname)) && shown < total) progress(total);
    /* an address with a choice, on a page that came without it */
    var q = new URLSearchParams(location.search), want = q.getAll('area[]').concat(q.get('care') || []);
    if (want.length && !base) { ins.forEach(function (i) { i.checked = want.indexOf(i.value) > -1; }); if (key() !== start) change(); }
    var warm = function () { load().catch(function () {}); }; fl.addEventListener('pointerenter', warm, { once: true }); fl.addEventListener('focusin', warm, { once: true }); foot.addEventListener('pointerenter', warm, { once: true });
  })();

  /* ---- phones ---- */
  if (small.matches) (function () {
    var root = d.documentElement, last = scrollY, turn = scrollY, due = 0, toc = d.querySelector('.toc'), prose = d.querySelector('.prose'), heads = [], now = null;
    if (toc && prose) {
      now = d.createElement('small'); toc.querySelector('summary').firstChild.after(now);
      heads = [].map.call(toc.querySelectorAll('ol a'), function (a) { return [a, d.getElementById(decodeURIComponent(a.hash.slice(1)))]; }).filter(function (x) { return x[1]; });
      toc.addEventListener('click', function (e) { if (e.target.closest('ol a')) toc.querySelector('details').open = false; });
    }
    function tick() {
      due = 0; var y = Math.max(0, scrollY), down = y > last; if (down !== tick.down) { turn = last; tick.down = down; } last = y;
      if (down && y > 260 && y - turn > 36) root.classList.add('head-off'); else if (!down && turn - y > 24 || y < 120) root.classList.remove('head-off');
      if (now) {
        var r = prose.getBoundingClientRect(), on = null; toc.style.setProperty('--read', Math.min(1, Math.max(0, (innerHeight * .4 - r.top) / r.height)).toFixed(3));
        heads.forEach(function (h) { if (h[1].getBoundingClientRect().top < 170) on = h; }); var t = on ? on[0].textContent : ''; if (now.textContent !== t) now.textContent = t;
      }
    }
    addEventListener('scroll', function () { if (!due) due = requestAnimationFrame(tick); }, { passive: true }); tick();

    /* the two buttons below: not over the keyboard, not over a form */
    var typing = false, forms = new Set(), bar = function () { root.classList.toggle('bar-off', typing || forms.size > 0); };
    d.addEventListener('focusin', function (e) { typing = e.target.matches('input:not([type=checkbox],[type=radio]),textarea'); bar(); });
    d.addEventListener('focusout', function () { typing = false; setTimeout(bar, 80); });
    var ob = new IntersectionObserver(function (es) { es.forEach(function (x) { forms[x.isIntersecting ? 'add' : 'delete'](x.target); }); bar(); }, { rootMargin: '-55% 0px -20% 0px' });
    $('.lead-form').forEach(function (f) { if (!f.closest('dialog')) ob.observe(f); });

    /* rows that slide: whole cards, and what to press for the next one */
    var arrow = function (k, t) { var e = d.createElement('button'); e.type = 'button'; e.setAttribute('aria-label', t); e.innerHTML = '<svg width="10" height="16" viewBox="0 0 10 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' + (k > 0 ? 'M8 2L2 8l6 6' : 'M2 2l6 6-6 6') + '"/></svg>'; return e; };
    $('.h-rev .rail,.fam-two .vids,.h-pod .eps,.h-pod .vids,.gal,.slide .pod-row,.slide .gx-slide,.gx-vids.gx-3,.gx-vids,.c-fam .c-vids').forEach(function (r) {
      var n = r.children.length; if (n < 2 || r.scrollWidth < r.clientWidth + 20) return;
      r.classList.add('m-rail');
      var w = d.createElement('div'), c = d.createElement('span'), go = [arrow(-1, 'הקודם'), arrow(1, 'הבא')], at = -1;
      var step = function () { return Math.abs(r.children[1].offsetLeft - r.children[0].offsetLeft) || r.clientWidth; }, many = n > 7;
      w.className = 'm-nav'; w.append(go[0], c, go[1]); r.after(w);
      if (many) c.dir = 'ltr'; else c.innerHTML = new Array(n + 1).join('<i></i>');
      var mark = function () {
        var max = r.scrollWidth - r.clientWidth, x = Math.abs(r.scrollLeft), i = x >= max - 4 ? n - 1 : Math.round(x / step());
        go[0].disabled = x < 4; go[1].disabled = x >= max - 4; if (i === at) return; at = i;
        if (many) c.textContent = (i + 1) + ' / ' + n; else [].forEach.call(c.children, function (q, k) { q.className = k === i ? 'on' : ''; });
      };
      go.forEach(function (g, k) { g.onclick = function () { r.scrollBy({ left: (k ? -1 : 1) * step(), behavior: still.matches ? 'auto' : 'smooth' }); }; });
      r.addEventListener('scroll', mark, { passive: true }); addEventListener('resize', mark); mark();
    });
  })();

  /* home page search: the button says how many homes are behind the choice; a second tap on a choice clears it */
  $('.finder form[data-homes]').forEach(function (f) {
    var N = JSON.parse(f.dataset.homes), sel = f.elements.area, out = f.querySelector('.f-n'), live = f.querySelector('.sr'), radios = $('input[name=care]', f), last;
    var care = function () { var r = radios.filter(function (x) { return x.checked; })[0]; return r ? r.value : ''; };
    [].forEach.call(sel.options, function (o) { o.dataset.t = o.textContent.trim(); });
    var show = function (e) {
      var c = care(), n = N[c + '|' + sel.value] || 0;
      [].forEach.call(sel.options, function (o) { var k = N[c + '|' + o.value] || 0; o.textContent = o.dataset.t + (o.value ? ' (' + k + ')' : ''); o.disabled = !k && !o.selected; });
      out.firstChild.textContent = n; out.lastChild.textContent = n === 1 ? 'בית אבות' : 'בתי אבות'; out.hidden = false; last = c;
      if (e && e.type === 'change') live.textContent = n + ' ' + out.lastChild.textContent;
    };
    radios.forEach(function (r) {
      r.addEventListener('click', function (e) { if (e.detail !== 0 && last === r.value) { r.checked = false; show({ type: 'change' }); } });
    });
    f.addEventListener('change', show); addEventListener('pageshow', show); show();
  });

  /* menu photos: fetched and decoded while the page rests, or at the first sign of interest in the menu */
  (function () {
    var pics = $('.site-top .mi-p img'), done;
    if (!pics.length) return;
    var warm = function () {
      if (done) return; done = true;
      pics.forEach(function (i) { if (small.matches !== !!i.closest('.mega')) { i.loading = 'eager'; if (i.decode) i.decode().catch(function () {}); } });
      var side = d.querySelector('.mega-side'); if (side && !small.matches) { var r = getComputedStyle(side, '::before').backgroundImage.match(/url\("?([^")]+)/); if (r) new Image().src = r[1]; }
    };
    ['pointerover', 'touchstart', 'focusin'].forEach(function (e) { d.querySelector('.site-top').addEventListener(e, warm, { once: true, passive: true }); });
    if (navigator.connection && navigator.connection.saveData) return;
    var rest = function () { (window.requestIdleCallback || function (f) { setTimeout(f, 600); })(warm, { timeout: 2500 }); };
    if (d.readyState === 'complete') rest(); else addEventListener('load', rest);
  })();

  /* the knowledge centre: topics, search, and the older articles behind a button */
  $('[data-hub]').forEach(function (h) {
    var P = $('.hub-p>article', h), L = $('.hub-l>article', h), tabs = $('.hub-t button', h), q = h.querySelector('input'), more = h.querySelector('.hub-m'), none = h.querySelector('.hub-0'), t = '', open = false, mp = small.matches ? 5 : 9, ml = small.matches ? 8 : 12;
    var norm = function (s) { return s.replace(/[\u0591-\u05C7"'׳״”“’‘]/g, '').toLowerCase(); };
    var all = P.concat(L); all.forEach(function (a) { a._t = norm(a.textContent); });
    var draw = function () {
      var w = norm(q.value).trim().split(/\s+/).filter(Boolean), plain = !t && !w.length, n = 0;
      h.classList.toggle('all', plain);
      all.forEach(function (a) {
        var ok = (!t || (' ' + a.dataset.g + ' ').indexOf(' ' + t + ' ') >= 0) && w.every(function (x) { return a._t.indexOf(x) >= 0; });
        if (ok) n++;
        a.hidden = !ok || (plain && !open && (P.indexOf(a) >= mp || L.indexOf(a) >= ml));
      });
      more.hidden = !plain || open; none.hidden = !!n;
      tabs.forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.t === t); });
    };
    tabs.forEach(function (b) { b.onclick = function () { t = b.dataset.t; draw(); }; });
    q.addEventListener('input', draw);
    more.firstElementChild.onclick = function () { open = true; draw(); var f = P[mp] || L[ml]; if (f) f.querySelector('a').focus({ preventScroll: true }); };
    addEventListener('pageshow', draw); draw();
  });
})();
