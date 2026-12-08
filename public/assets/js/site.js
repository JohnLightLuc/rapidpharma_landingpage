/* RapidPharma · consentement cookies, mesure d'audience, validation et anti-spam du formulaire de contact.
   Aucune clé secrète ici : seuls des identifiants publics (ID de mesure, clé de site anti-robot) sont lus depuis <meta>. */
(function () {
  var CONSENT_KEY = 'rp-consent-v1';
  var meta = function (n) { var m = document.querySelector('meta[name="' + n + '"]'); return m ? m.content : ''; };

  function loadAnalytics() {
    var id = meta('rp-analytics-id');
    if (!id || /X{4,}/.test(id)) return;
    window['ga-disable-' + id] = false; // nouvel accord après un refus
    if (window.__rpGa) return;
    window.__rpGa = true;
    var s = document.createElement('script');
    s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(id);
    document.head.appendChild(s);
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', id, { anonymize_ip: true });
  }

  // Retrait du consentement : arrêt immédiat de la mesure et suppression de ses cookies
  function stopAnalytics() {
    var id = meta('rp-analytics-id');
    if (id) window['ga-disable-' + id] = true;
    var parts = location.hostname.split('.');
    document.cookie.split(';').forEach(function (c) {
      var name = c.split('=')[0].trim();
      if (!/^_ga(_|$)/.test(name)) return;
      var gone = name + '=; path=/; expires=Thu, 01 Jan 1970 00:00:00 GMT';
      document.cookie = gone;
      for (var i = 0; i < parts.length - 1; i++) document.cookie = gone + '; domain=.' + parts.slice(i).join('.');
    });
  }

  function track(name, params) { if (window.gtag) window.gtag('event', name, params || {}); }

  function initConsent() {
    var box = document.getElementById('rp-cookies');
    if (!box) return;
    var show = function () { box.style.display = 'flex'; };
    var hide = function () { box.style.display = 'none'; };
    var set = function (v) { try { localStorage.setItem(CONSENT_KEY, JSON.stringify({ v: v, at: Date.now() })); } catch (e) {} hide(); if (v === 'yes') loadAnalytics(); else stopAnalytics(); };
    var cur = null; try { cur = JSON.parse(localStorage.getItem(CONSENT_KEY) || 'null'); } catch (e) {}
    if (!cur || Date.now() - cur.at > 1000 * 60 * 60 * 24 * 180) show(); else if (cur.v === 'yes') loadAnalytics();
    var y = document.getElementById('rp-cookie-yes'), n = document.getElementById('rp-cookie-no'), p = document.getElementById('rp-cookie-prefs');
    if (y) y.addEventListener('click', function () { set('yes'); });
    if (n) n.addEventListener('click', function () { set('no'); });
    if (p) p.addEventListener('click', function (e) { e.preventDefault(); show(); });
  }

  var EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  var PHONE = /^(\+?225)?\s*0?\d(?:[\s.-]?\d){8,9}$/;

  function initForm() {
    var f = document.getElementById('rp-contact');
    if (!f) return;
    var loadedAt = Date.now(); // piège temporel côté navigateur ; le champ _ts (chiffré) est vérifié côté serveur
    var rules = {
      nom: function (v) { return v.trim().length < 2 ? 'Indiquez votre nom (2 caractères minimum).' : ''; },
      contact: function (v) { v = v.trim(); return !v ? 'Indiquez un téléphone ou un e-mail.' : (EMAIL.test(v) || PHONE.test(v.replace(/\s/g, ' ')) ? '' : 'Téléphone (10 chiffres) ou e-mail invalide.'); },
      message: function (v) { v = v.trim(); return v.length < 10 ? 'Votre message est trop court (10 caractères minimum).' : v.length > 3000 ? 'Votre message est trop long (3 000 caractères maximum).' : ''; }
    };
    var errEl = function (name) {
      var e = f.querySelector('.rp-err[data-err="' + name + '"]');
      if (!e) { var input = f.querySelector('[name=' + name + ']'); e = document.createElement('span'); e.className = 'rp-err'; e.setAttribute('data-err', name); e.id = 'err-' + name; input.setAttribute('aria-describedby', e.id); input.parentNode.appendChild(e); }
      return e;
    };
    var check = function (name) {
      var input = f.querySelector('[name=' + name + ']'); if (!input) return true;
      var msg = name === 'consent' ? (input.checked ? '' : 'x') : rules[name](input.value);
      var e = errEl(name); if (name !== 'consent' && msg) e.textContent = msg;
      e.style.display = msg ? 'block' : 'none'; input.setAttribute('aria-invalid', msg ? 'true' : 'false');
      return !msg;
    };
    ['nom', 'contact', 'message'].forEach(function (n) {
      var i = f.querySelector('[name=' + n + ']'); if (!i) return;
      i.addEventListener('blur', function () { if (i.value) check(n); });
      i.addEventListener('input', function () { if (i.getAttribute('aria-invalid') === 'true') check(n); });
    });
    var c = f.querySelector('[name=consent]'); if (c) c.addEventListener('change', function () { check('consent'); });
    f.addEventListener('submit', function (e) {
      var ok = ['nom', 'contact', 'message', 'consent'].map(check).every(Boolean);
      if (!ok) { e.preventDefault(); var bad = f.querySelector('[aria-invalid="true"]'); if (bad) bad.focus(); return; }
      var hp = f.querySelector('[name=website]');
      var tooFast = Date.now() - loadedAt < 3000;
      if ((hp && hp.value) || tooFast) { e.preventDefault(); return; } // robot : envoi ignoré silencieusement
      track('generate_lead', { form: 'contact' });
      if (f.getAttribute('data-demo') === '1' || !f.getAttribute('action')) {
        e.preventDefault(); f.reset(); loadedAt = Date.now();
        var okEl = document.getElementById('rp-contact-ok'); if (okEl) okEl.style.display = 'flex';
      }
    });
  }

  function initCtas() {
    document.querySelectorAll('a[href="#telecharger"], a[href*="play.google"], a[href*="apps.apple"]').forEach(function (a) {
      a.addEventListener('click', function () { track('cta_click', { cta: a.textContent.trim().slice(0, 40) }); });
    });
  }

  window.RPSite = { init: function () { if (window.__rpSiteInit) return; window.__rpSiteInit = true; initConsent(); initForm(); initCtas(); }, track: track };
  if (document.readyState !== 'loading') setTimeout(function () { if (document.getElementById('rp-contact') || document.getElementById('rp-cookies')) window.RPSite.init(); }, 0);
  else document.addEventListener('DOMContentLoaded', function () { window.RPSite.init(); });
})();
