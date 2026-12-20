(function () {
  // Parallaxe : l'image de fond défile plus lentement que la page.
  var hero = document.querySelector('[data-parallax-hero]');
  var band = document.querySelector('[data-parallax-band]');
  var mq = window.matchMedia('(prefers-reduced-motion: reduce)');
  var raf = null, on = false;
  function bg(el) { return el && el.querySelector('.photo'); }
  function tick() {
    raf = null;
    var vh = window.innerHeight;
    if (hero) { var r = hero.getBoundingClientRect(); bg(hero).style.setProperty('--py', Math.max(-120, Math.min(120, -r.top * 0.3)) + 'px'); }
    if (band) { var b = band.getBoundingClientRect(); bg(band).style.setProperty('--py', Math.max(-140, Math.min(140, (b.top + b.height / 2 - vh / 2) * -0.3)) + 'px'); }
  }
  function onScroll() { if (!raf) raf = requestAnimationFrame(tick); }
  function sync() {
    if (mq.matches) {
      if (on) { window.removeEventListener('scroll', onScroll); window.removeEventListener('resize', onScroll); on = false; }
      [hero, band].forEach(function (el) { if (bg(el)) bg(el).style.setProperty('--py', '0px'); });
    } else if (!on) {
      window.addEventListener('scroll', onScroll, { passive: true }); window.addEventListener('resize', onScroll); on = true; tick();
    }
  }
  if (mq.addEventListener) mq.addEventListener('change', sync);
  sync();

  // Lecteur d'extraits : un seul titre joue à la fois (attribut data-src sur la ligne).
  var audio = new Audio(), current = null;
  function reset() { if (current) { current.classList.remove('is-playing'); current.querySelector('.play').setAttribute('aria-pressed', 'false'); } current = null; }
  audio.addEventListener('ended', reset);
  document.querySelectorAll('.track .play').forEach(function (btn) {
    var row = btn.closest('.track');
    if (!row.dataset.src) { btn.disabled = true; btn.style.opacity = '0.35'; btn.title = 'Extrait bientôt disponible'; return; }
    btn.addEventListener('click', function () {
      if (current === row) { audio.pause(); reset(); return; }
      reset(); audio.src = row.dataset.src; audio.play();
      current = row; row.classList.add('is-playing'); btn.setAttribute('aria-pressed', 'true');
    });
  });
})();
