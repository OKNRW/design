/* OKNRW Designsystem: Verhalten für Spotlight, Magnet-Buttons, Laufband, mobiles Menü und Themenverlauf. Ohne Abhängigkeiten. */
(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function spot(el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--mx', (e.clientX - r.left) + 'px');
      el.style.setProperty('--my', (e.clientY - r.top) + 'px');
    });
  }
  function magnet(el) {
    if (reduce) return;
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect();
      var x = ((e.clientX - r.left) / r.width - 0.5) * 8;
      var y = ((e.clientY - r.top) / r.height - 0.5) * 8;
      el.style.setProperty('--tx', x.toFixed(1) + 'px');
      el.style.setProperty('--ty', y.toFixed(1) + 'px');
    });
    el.addEventListener('pointerleave', function () {
      el.style.setProperty('--tx', '0px');
      el.style.setProperty('--ty', '0px');
    });
  }
  function marquee(el) {
    var btn = el.querySelector('.ok-marquee__toggle');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var paused = el.classList.toggle('is-paused');
      btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
      btn.setAttribute('aria-label', paused ? 'Laufband fortsetzen' : 'Laufband anhalten');
    });
  }
  function menu(btn) {
    var panel = document.getElementById(btn.getAttribute('aria-controls'));
    if (!panel) return;
    btn.addEventListener('click', function () {
      var open = panel.classList.toggle('is-open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      btn.setAttribute('aria-label', open ? 'Menü schließen' : 'Menü öffnen');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && panel.classList.contains('is-open')) { panel.classList.remove('is-open'); btn.setAttribute('aria-expanded', 'false'); btn.focus(); }
    });
  }
  // Themenverlauf: Anzeige von Jahr, Thema, Wert und Fallzahl beim Zeigen auf ein Feld; Umschalter für weitere Themen.
  // Ohne Skript bleiben alle Zeilen sichtbar und der Umschalter verborgen.
  function verlauf(el) {
    var anzeige = el.querySelector('.ok-verlauf__anzeige');
    var tabelle = el.querySelector('table');
    var btn = el.querySelector('[data-ok-verlauf-weitere]');
    if (btn) {
      el.classList.add('is-kompakt');
      btn.hidden = false;
      btn.setAttribute('aria-expanded', 'false');
      btn.addEventListener('click', function () {
        var kompakt = el.classList.toggle('is-kompakt');
        btn.setAttribute('aria-expanded', kompakt ? 'false' : 'true');
        btn.textContent = kompakt ? 'Weitere Themen zeigen' : 'Weitere Themen ausblenden';
      });
    }
    if (!anzeige || !tabelle || !tabelle.tHead) return;
    var kopf = tabelle.tHead.rows[0].cells;
    var n = tabelle.querySelector('.ok-verlauf__n');
    tabelle.addEventListener('pointerover', function (e) {
      var td = e.target.closest ? e.target.closest('td.ok-verlauf__wert') : null;
      if (!td) return;
      var i = td.cellIndex;
      var th = td.parentNode.cells[0];
      var thema = (th.getAttribute('data-thema') || th.firstChild.textContent).trim();
      var text = kopf[i].textContent.trim() + ', ' + thema + ': ' + td.textContent.trim() + ' Prozent';
      if (n && n.cells[i]) text += ' von ' + n.cells[i].textContent.trim() + ' Runden';
      anzeige.textContent = text;
      anzeige.classList.add('is-wert');
    });
  }
  function init(root) {
    root = root || document;
    root.querySelectorAll('.ok-spot:not([data-ok-ready])').forEach(function (el) { el.setAttribute('data-ok-ready', ''); spot(el); });
    root.querySelectorAll('.ok-magnet:not([data-ok-ready])').forEach(function (el) { el.setAttribute('data-ok-ready', ''); magnet(el); });
    root.querySelectorAll('[data-ok-menu]:not([data-ok-ready])').forEach(function (el) { el.setAttribute('data-ok-ready', ''); menu(el); });
    root.querySelectorAll('.ok-marquee:not([data-ok-ready])').forEach(function (el) { el.setAttribute('data-ok-ready', ''); marquee(el); });
    root.querySelectorAll('.ok-verlauf:not([data-ok-ready])').forEach(function (el) { el.setAttribute('data-ok-ready', ''); verlauf(el); });
  }
  window.OKNRW = window.OKNRW || {};
  window.OKNRW.init = init;
  if (document.readyState !== 'loading') init(document);
  else document.addEventListener('DOMContentLoaded', function () { init(document); });
})();
