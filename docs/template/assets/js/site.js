/* Akpene Kassenin — script commun à toutes les pages */
(function () {
  var root = document.documentElement;
  var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  /* --- Couleur du bandeau (sélecteur ajouté sur chaque page, pour la maquette) ---
     Chaque thème : [nom, couleur du bandeau, couleur des halos, couleur dorée] */
  var GOLD = '#D9A441';
  var palette = [
    ['Yesu Lɔ mi', '#2D2924', '#D66824', '#DCBB5B'],   /* couleurs de la pochette */
    ['Violet foncé', '#2E1A47', GOLD, GOLD], ['Prune', '#4A1942', GOLD, GOLD], ['Bleu nuit', '#14213D', GOLD, GOLD],
    ['Indigo', '#2B2D6E', GOLD, GOLD], ['Bordeaux', '#5C1A2B', GOLD, GOLD], ['Émeraude', '#0F3D33', GOLD, GOLD],
    ['Noir', '#16141A', GOLD, GOLD]
  ];
  var DEFAULT = palette[1];
  var picker = document.createElement('div');
  picker.className = 'picker';
  picker.innerHTML =
    '<div class="panel" role="dialog" aria-label="Couleur du bandeau"><p>Couleur du bandeau</p><div class="sw"></div>' +
    '<div class="custom"><span>Couleur libre</span><input type="color" aria-label="Couleur libre"></div></div>' +
    '<button type="button" aria-expanded="false"><i></i>Couleur</button>';
  document.body.appendChild(picker);
  var sw = picker.querySelector('.sw'), custom = picker.querySelector('input[type=color]'), pbtn = picker.querySelector('button[aria-expanded]');
  function setTheme(c, glow, gold) {
    root.style.setProperty('--banner', c);
    root.style.setProperty('--glow', glow);
    root.style.setProperty('--gold', gold);
    custom.value = c;
    sw.querySelectorAll('button').forEach(function (b) { b.setAttribute('aria-pressed', b.dataset.c.toLowerCase() === c.toLowerCase()); });
    try { localStorage.setItem('banner-theme', JSON.stringify([c, glow, gold])); } catch (e) {}
  }
  palette.forEach(function (p) {
    var b = document.createElement('button');
    b.type = 'button'; b.dataset.c = p[1]; b.title = p[0];
    b.style.background = 'radial-gradient(circle at 25% 25%, ' + p[2] + ' 0 18%, transparent 19%), ' + p[1];
    b.innerHTML = '<span>' + p[0] + '</span>';
    b.addEventListener('click', function () { setTheme(p[1], p[2], p[3]); });
    sw.appendChild(b);
  });
  custom.addEventListener('input', function () { setTheme(custom.value, GOLD, GOLD); });
  var saved = null; try { saved = JSON.parse(localStorage.getItem('banner-theme') || 'null'); } catch (e) {}
  if (saved && saved.length === 3) setTheme(saved[0], saved[1], saved[2]); else setTheme(DEFAULT[1], DEFAULT[2], DEFAULT[3]);
  pbtn.addEventListener('click', function () { var o = picker.classList.toggle('open'); pbtn.setAttribute('aria-expanded', o); });

  /* --- Menu : transparent sur le bandeau, blanc ensuite --- */
  var nav = document.getElementById('nav'), hero = document.querySelector('.hero, .page-hero');
  function navState() { if (nav && hero) nav.classList.toggle('solid', hero.getBoundingClientRect().bottom < 90); }

  /* --- Menu mobile --- */
  var burger = document.getElementById('burger');
  function closeMenu() { if (!nav) return; nav.classList.remove('open'); burger.setAttribute('aria-expanded', 'false'); burger.setAttribute('aria-label', 'Ouvrir le menu'); }
  if (burger) {
    burger.addEventListener('click', function () {
      var o = nav.classList.toggle('open');
      burger.setAttribute('aria-expanded', o); burger.setAttribute('aria-label', o ? 'Fermer le menu' : 'Ouvrir le menu');
    });
    document.querySelectorAll('#menu a').forEach(function (a) { a.addEventListener('click', closeMenu); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });
    window.addEventListener('resize', function () { if (window.innerWidth > 900) closeMenu(); });
  }

  /* --- Parallaxe : chaque calque [data-speed] défile à sa propre vitesse --- */
  var sections = Array.prototype.slice.call(document.querySelectorAll('[data-parallax]'));
  var raf = null;
  function parallax() {
    var vh = window.innerHeight, k = window.innerWidth < 600 ? 0.5 : 1; /* plus douce sur mobile */
    sections.forEach(function (s) {
      var r = s.getBoundingClientRect();
      if (r.bottom < 0 || r.top > vh) return;
      var offset = s === hero ? -r.top : (r.top + r.height / 2 - vh / 2) * -1;
      s.querySelectorAll('[data-speed]').forEach(function (el) {
        el.style.transform = 'translate3d(0,' + (offset * parseFloat(el.dataset.speed) * k).toFixed(1) + 'px,0)';
      });
    });
  }
  function onScroll() {
    if (raf) return;
    raf = requestAnimationFrame(function () { raf = null; navState(); if (!reduce) parallax(); });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', onScroll);
  onScroll();

  /* --- Apparition au défilement + compteurs --- */
  function count(el) {
    var end = +el.dataset.count, suf = el.dataset.suffix || '', t0 = null;
    if (reduce) { el.textContent = end + suf; return; }
    function step(t) { t0 = t0 || t; var p = Math.min(1, (t - t0) / 1400); el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))) + suf; if (p < 1) requestAnimationFrame(step); }
    requestAnimationFrame(step);
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      e.target.querySelectorAll('[data-count]').forEach(count);
      io.unobserve(e.target);
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });

  /* --- Liste des titres : un seul en lecture (à brancher sur un vrai lecteur) --- */
  document.querySelectorAll('.track .play').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var row = btn.closest('.track'), was = row.classList.contains('on');
      document.querySelectorAll('.track').forEach(function (t) { t.classList.remove('on'); t.querySelector('.play').setAttribute('aria-pressed', 'false'); });
      if (!was) { row.classList.add('on'); btn.setAttribute('aria-pressed', 'true'); }
    });
  });

  /* --- Onglets de filtre : <div class="filters" data-target="#grille"> + éléments [data-cat] --- */
  document.querySelectorAll('.filters').forEach(function (bar) {
    var target = document.querySelector(bar.dataset.target);
    bar.querySelectorAll('button').forEach(function (b) {
      b.addEventListener('click', function () {
        bar.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
        target.querySelectorAll('[data-cat]').forEach(function (it) {
          it.classList.toggle('is-hidden', b.dataset.f !== 'all' && it.dataset.cat.split(' ').indexOf(b.dataset.f) < 0);
        });
      });
    });
  });

  /* --- Vidéos YouTube : la vidéo ne se charge qu'au clic (data-yt = identifiant YouTube) --- */
  document.querySelectorAll('.video[data-yt]').forEach(function (v) {
    v.addEventListener('click', function (e) {
      e.preventDefault();
      var id = v.dataset.yt;
      if (!/^[\w-]{11}$/.test(id)) return;          /* identifiant pas encore renseigné */
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1';
      f.title = v.querySelector('b') ? v.querySelector('b').textContent : 'Vidéo';
      f.allow = 'autoplay; encrypted-media; picture-in-picture'; f.allowFullscreen = true;
      v.querySelector('.ph').replaceWith(f);
    });
  });

  /* --- Formulaires de la maquette : pas d'envoi --- */
  document.querySelectorAll('form[data-demo]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var b = f.querySelector('[type=submit]');
      if (b) { b.textContent = f.dataset.demo || 'Merci !'; b.disabled = true; }
    });
  });
})();
