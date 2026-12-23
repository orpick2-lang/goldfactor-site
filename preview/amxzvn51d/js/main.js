(function () {
  var self = document.currentScript;
  var d = document, $ = function (s, r) { return [].slice.call((r || d).querySelectorAll(s)); };
  var small = matchMedia('(max-width: 980px)'), still = matchMedia('(prefers-reduced-motion: reduce)');

  /* mega menu */
  var opens = $('.nav button[aria-controls]');
  function mark_() { d.querySelector('.site-top').classList.toggle('open', opens.some(function (b) { return b.getAttribute('aria-expanded') === 'true'; })); }
  function shut(except) {
    opens.forEach(function (b) { if (b !== except) { b.setAttribute('aria-expanded', 'false'); d.getElementById(b.getAttribute('aria-controls')).hidden = true; } });
    mark_();
  }
  opens.forEach(function (b) {
    var panel = d.getElementById(b.getAttribute('aria-controls')), li = b.parentNode, t, at = 0;
    function set(on) { shut(b); b.setAttribute('aria-expanded', on); panel.hidden = !on; at = Date.now(); mark_(); }
    b.addEventListener('click', function () { if (Date.now() - at > 350) set(b.getAttribute('aria-expanded') !== 'true'); });
    li.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { clearTimeout(t); t = setTimeout(function () { if (panel.hidden) set(true); }, 130); } });
    li.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') { clearTimeout(t); t = setTimeout(function () { set(false); }, 260); } });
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
  $('.gx-gal img, .gx-quotes img, .pr-c > img, .prose .wp-block-image:not(.gx-ico) img').forEach(function (i) {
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

  /* services: the frame shows the service you point at; until you do, it follows the scroll */
  (function () {
    var box = d.querySelector('.svx'); if (!box || !matchMedia('(min-width: 981px)').matches) return;
    var all = [].slice.call(box.children), cur = 0, hand = false, due = 0;
    new IntersectionObserver(function (e, o) { if (e[0].isIntersecting) { o.disconnect(); all.forEach(function (a) { a.querySelector('img').loading = 'eager'; }); } }, { rootMargin: '1200px' }).observe(box);
    function show(i) {
      if (i === cur) return;
      all.forEach(function (a, k) { a.classList.toggle('was', k === cur); a.classList.toggle('on', k === i); });
      cur = i;
    }
    box.addEventListener('pointerover', function (e) { var a = e.target.closest('a'); if (a && e.pointerType === 'mouse') { hand = true; if (!e.target.closest('.ph')) show(all.indexOf(a)); } });
    box.addEventListener('pointermove', function (e) { var r = box.getBoundingClientRect(); box.style.setProperty('--mx', ((e.clientX - r.left) / r.width * 2 - 1).toFixed(2)); box.style.setProperty('--my', ((e.clientY - r.top) / r.height * 2 - 1).toFixed(2)); });
    box.addEventListener('pointerleave', function () { hand = false; });
    all.forEach(function (a, i) { a.addEventListener('focus', function () { hand = true; show(i); }); a.addEventListener('blur', function () { hand = false; }); });
    addEventListener('scroll', function () {
      if (due || hand) return;
      due = requestAnimationFrame(function () {
        due = 0; var r = box.getBoundingClientRect(); if (r.bottom < 0 || r.top > innerHeight) return;
        show(Math.max(0, Math.min(all.length - 1, Math.floor((innerHeight * .5 - r.top) / r.height * all.length))));
      });
    }, { passive: true });
  })();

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
  $('.rail:not(.svx)').forEach(function (r) {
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
    $('.h-doors a,.h-rev figure,.home .lead .wrap').forEach(function (el) {
      el.addEventListener('pointermove', function (e) { var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height; el.style.setProperty('--x', x); el.style.setProperty('--y', y); });
    });
    /* main buttons pull slightly toward the pointer */
    $('.btn').forEach(function (el) {
      el.addEventListener('pointermove', function (e) { var r = el.getBoundingClientRect(); el.style.translate = ((e.clientX - r.left - r.width / 2) * .12).toFixed(1) + 'px ' + ((e.clientY - r.top - r.height / 2) * .22).toFixed(1) + 'px'; });
      el.addEventListener('pointerleave', function () { el.style.translate = ''; });
    });
    /* a drag cursor over the rails */
    var cur = d.createElement('i'); cur.className = 'dragger'; cur.setAttribute('aria-hidden', 'true'); d.body.append(cur);
    $('.rail:not(.svx)').forEach(function (r) {
      r.addEventListener('pointermove', function (e) { cur.style.transform = 'translate(' + e.clientX + 'px,' + e.clientY + 'px)'; cur.classList.toggle('on', !e.target.closest('button')); });
      r.addEventListener('pointerleave', function () { cur.classList.remove('on'); });
    });
  }

  /* hero film: joins after the page is ready, plays one clean segment in a loop */
  var hero = d.querySelector('.hero'), film = d.querySelector('.film'), ctl = null;
  function fileFilm(src) {
    var v = d.createElement('video'); v.muted = v.loop = v.playsInline = true; v.src = src;
    v.addEventListener('playing', function () { film.classList.add('on'); }, { once: true });
    film.append(v); v.play().catch(function () {});
    return { play: function () { v.play(); }, pause: function () { v.pause(); } };
  }
  function tubeFilm(id, from, to) {
    var f = d.createElement('iframe'), warm = Math.max(0, from - 4), alive = 0, state = -1, sharp = 0, began = 0;
    f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&mute=1&controls=0&playsinline=1&disablekb=1&fs=0&rel=0&iv_load_policy=3&cc_load_policy=0&enablejsapi=1&start=' + warm + '&origin=' + encodeURIComponent(location.origin);
    f.allow = 'autoplay; encrypted-media'; f.tabIndex = -1; f.title = ''; f.referrerPolicy = 'strict-origin-when-cross-origin';
    function say(m) { if (f.contentWindow) f.contentWindow.postMessage(JSON.stringify(m), '*'); }
    function cmd(n, a) { say({ event: 'command', func: n, args: a || [] }); }
    addEventListener('message', function (e) {
      if (e.source !== f.contentWindow || typeof e.data !== 'string') return;
      var m; try { m = JSON.parse(e.data); } catch (x) { return; }
      var n = m.info || {}, t = n.currentTime;
      if (n.playbackQuality) sharp = /^hd|high/.test(n.playbackQuality);
      if (typeof n.playerState === 'number') { state = n.playerState; if (state !== 1) film.classList.remove('on'); }
      if (typeof t !== 'number') return;
      alive = 1; if (state === 1 && !began) began = Date.now();
      /* stays on the sharp still until YouTube delivers HD, so nobody sees a blurred film */
      if (!began || Date.now() - began < 3600 || !sharp) { if (to && t > to) cmd('seekTo', [from, true]); return; }
      if (to && t > to - 1.3) film.classList.remove('on');
      if (to && t > to) cmd('seekTo', [Math.max(0, from - .4), true]);
      else if (state === 1 && t >= from && (!to || t < to - 1.3)) film.classList.add('on');
    });
    var hi = setInterval(function () { if (alive) return clearInterval(hi); say({ event: 'listening', id: 1, channel: 'widget' }); }, 400);
    setTimeout(function () { clearInterval(hi); }, 15000);
    film.append(f);
    return { play: function () { cmd('playVideo'); }, pause: function () { cmd('pauseVideo'); } };
  }
  if (hero) {
    var net = navigator.connection || {};
    if (!still.matches && !net.saveData) addEventListener('load', function () {
      setTimeout(function () {
        if (window.gfScene) ctl = window.gfScene;
        else if (film.dataset.video) ctl = fileFilm(film.dataset.video);
        else if (film.dataset.film) ctl = tubeFilm(film.dataset.film, +film.dataset.from, +film.dataset.to);
      }, 600);
    });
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
})();
